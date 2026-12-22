<?php
/**
 * Fungsi perhitungan KPI Maintenance & Aset untuk dipakai bersama oleh halaman layar dan laporan cetak.
 */

function hitungKpiMaintenance(mysqli $konek, string $dari, string $sampai): array
{
    // 1. Kepatuhan jadwal: inspeksi tepat/sebelum jadwal ÷ inspeksi jatuh tempo (termasuk belum dilaksanakan)
    $stmtDone = $konek->prepare("
        SELECT COUNT(*) AS total_done,
               SUM(CASE WHEN tanggal_pelaksanaan <= tanggal_jadwal THEN 1 ELSE 0 END) AS tepat_waktu
        FROM inspeksi
        WHERE tanggal_jadwal BETWEEN ? AND ?
    ");
    $stmtDone->bind_param('ss', $dari, $sampai);
    $stmtDone->execute();
    $resDone = $stmtDone->get_result()->fetch_assoc();
    $totalDone = (int) ($resDone['total_done'] ?? 0);
    $tepatWaktu = (int) ($resDone['tepat_waktu'] ?? 0);

    $stmtDue = $konek->prepare("
        SELECT COUNT(*) AS belum_laksana
        FROM jadwal_maintenance j
        JOIN barang b ON j.id_barang = b.id
        WHERE j.aktif = 1
          AND b.deleted_at IS NULL
          AND b.status_barang != 'Dimusnahkan'
          AND j.tanggal_berikutnya BETWEEN ? AND ?
          AND j.tanggal_berikutnya <= CURDATE()
    ");
    $stmtDue->bind_param('ss', $dari, $sampai);
    $stmtDue->execute();
    $belumLaksana = (int) ($stmtDue->get_result()->fetch_assoc()['belum_laksana'] ?? 0);

    $penyebutKepatuhan = $totalDone + $belumLaksana;
    $persenKepatuhan = $penyebutKepatuhan > 0 ? ($tepatWaktu / $penyebutKepatuhan) * 100 : null;
    $nilaiKepatuhan = $penyebutKepatuhan > 0
        ? number_format($persenKepatuhan, 1) . '% (' . $tepatWaktu . '/' . $penyebutKepatuhan . ')'
        : 'tidak ada data';

    // 2. Rata-rata lama perbaikan: AVG(tgl_selesai - tgl_mulai) untuk perbaikan selesai dalam periode
    $stmtPerb = $konek->prepare("
        SELECT COUNT(*) AS jml,
               SUM(DATEDIFF(tgl_selesai, tgl_mulai)) AS total_hari,
               AVG(DATEDIFF(tgl_selesai, tgl_mulai)) AS rata_hari
        FROM perbaikan_aset
        WHERE tgl_selesai IS NOT NULL AND tgl_selesai BETWEEN ? AND ?
    ");
    $stmtPerb->bind_param('ss', $dari, $sampai);
    $stmtPerb->execute();
    $resPerb = $stmtPerb->get_result()->fetch_assoc();
    $jmlPerb = (int) ($resPerb['jml'] ?? 0);
    $totalHariPerb = (int) ($resPerb['total_hari'] ?? 0);
    $rataHariPerb = $jmlPerb > 0 ? (float) $resPerb['rata_hari'] : null;
    $nilaiLamaPerbaikan = $jmlPerb > 0
        ? number_format($rataHariPerb, 1) . ' hari (' . $jmlPerb . ' perbaikan)'
        : 'tidak ada data';

    // 3. Persentase aset baik (kondisi saat ini, tanpa filter periode)
    $resAset = $konek->query("
        SELECT COUNT(*) AS total_aktif,
               SUM(CASE WHEN kondisi_barang = 'B' THEN 1 ELSE 0 END) AS total_baik
        FROM barang
        WHERE deleted_at IS NULL AND status_barang = 'Aktif'
    ")->fetch_assoc();
    $totalAktif = (int) ($resAset['total_aktif'] ?? 0);
    $totalBaik = (int) ($resAset['total_baik'] ?? 0);
    $persenAsetBaik = $totalAktif > 0 ? ($totalBaik / $totalAktif) * 100 : null;
    $nilaiAsetBaik = $totalAktif > 0
        ? number_format($persenAsetBaik, 1) . '% (' . $totalBaik . '/' . $totalAktif . ')'
        : 'tidak ada data';

    return [
        'kepatuhan_jadwal' => [
            'nama'       => 'Kepatuhan Jadwal',
            'nilai'      => $persenKepatuhan,
            'pembilang'  => $tepatWaktu,
            'penyebut'   => $penyebutKepatuhan,
            'nilai_teks' => $nilaiKepatuhan,
            'rumus'      => 'Inspeksi tepat/sebelum jadwal ÷ (total inspeksi pada periode + jadwal jatuh tempo belum dilaksanakan)',
        ],
        'rata_lama_perbaikan' => [
            'nama'       => 'Rata-rata Lama Perbaikan',
            'nilai'      => $rataHariPerb,
            'pembilang'  => $totalHariPerb,
            'penyebut'   => $jmlPerb,
            'nilai_teks' => $nilaiLamaPerbaikan,
            'rumus'      => 'Total selisih hari (tgl_selesai - tgl_mulai) ÷ jumlah perbaikan selesai dalam periode',
        ],
        'persentase_aset_baik' => [
            'nama'       => 'Persentase Aset Baik',
            'nilai'      => $persenAsetBaik,
            'pembilang'  => $totalBaik,
            'penyebut'   => $totalAktif,
            'nilai_teks' => $nilaiAsetBaik,
            'rumus'      => 'Jumlah barang aktif berkondisi Baik (B) ÷ total barang aktif (kondisi saat ini, tanpa filter periode)',
        ],
    ];
}
