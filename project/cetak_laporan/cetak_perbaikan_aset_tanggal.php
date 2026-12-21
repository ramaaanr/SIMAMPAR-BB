<?php
include '../setting/koneksi.php';
session_start();

// cek apakah user sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit;
}


// Ambil parameter tanggal
$tglawal = $_GET['tglawal'] ?? null;
$tglakhir = $_GET['tglakhir'] ?? null;

$filter_tanggal = "";
if ($tglawal && $tglakhir) {
    $filter_tanggal = "AND p.tgl_mulai BETWEEN '$tglawal' AND '$tglakhir'";
}

// Ambil data perbaikan aset
$query = mysqli_query($konek, "
    SELECT p.*, i.nama_inventaris, i.kode_inventaris
    FROM perbaikan_aset p 
    INNER JOIN inventaris i ON p.id_inventaris = i.id 
    WHERE 1=1 $filter_tanggal 
    ORDER BY p.tgl_mulai ASC
");
?>

<style>
    .kop-surat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: center;
        margin-bottom: 20px;
        position: relative;
        width: 100%;
    }

    .kop-surat .logo-kiri {
        position: absolute;
        left: 20px;
        top: 8px;
        width: 130px;
        height: auto;
    }

    .kop-surat .logo-kanan {
        position: absolute;
        right: 20px;
        top: 10px;
        width: 90px;
        height: auto;
    }

    .kop-surat .judul {
        flex: 1;
        text-align: center;
    }

    .kop-surat h2, .kop-surat h3 {
        margin: 0;
        text-transform: uppercase;
    }

    .kop-surat h2 {
        font-size: 18px;
    }

    .kop-surat h3 {
        font-size: 16px;
    }

    .line {
        border-bottom: 3px solid black;
        margin-top: 5px;
        margin-bottom: 20px;
    }

    .demo {
        border: 1px solid;
        border-collapse: collapse;
        padding: 5px;
        width: 100%;
    }

    .demo th, .demo td {
        border: 1px solid;
        padding: 8px;
        text-align: center;
    }
</style>

<center>
<div class="kop-surat">
    <img src="../img/logo-perumda.png" alt="Logo Perusahaan" class="logo-kiri">
    <div class="judul">
        <h2>PERUSAHAAN UMUM DAERAH (PERUMDA)<br> PASAR BAUNTUNG BATUAH</h2>
        <p><i>Kabupaten Banjar, Kalimantan Selatan</i><br>
        <i>Jl. Ahmad Yani No. 1, Martapura</i><br>
        <i>0812-3456-7890</i></p>
    </div>
    <img src="../img/logo-kab-banjar.png" alt="Logo Kabupaten" class="logo-kanan">
</div>
<div class="line"></div>

<u><h3>LAPORAN DATA PERBAIKAN ASET</h3></u>
<?php if ($tglawal && $tglakhir): ?>
    <p><strong>Periode: <?= tgl_indo($tglawal) ?> s/d <?= tgl_indo($tglakhir) ?></strong></p>
<?php endif; ?>

<table class="table table-bordered demo">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Inventaris</th>
            <th>Nama Inventaris</th>
            <th>No Register</th>
            <th>Jenis Perbaikan</th>
            <th>Biaya</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $total_biaya = 0;
        while ($row = mysqli_fetch_assoc($query)) {
            $total_biaya += $row['biaya'];
            echo "<tr>
                    <td>$no</td>
                    <td>{$row['kode_inventaris']}</td>
                    <td>{$row['nama_inventaris']}</td>
                    <td>{$row['no_register']}</td>
                    <td>{$row['jenis_perbaikan']}</td>
                    <td>Rp. " . number_format($row['biaya'], 0, ',', '.') . "</td>
                    <td>{$row['tgl_mulai']}</td>
                    <td>{$row['tgl_selesai']}</td>
                    <td>{$row['keterangan']}</td>
                </tr>";
            $no++;
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" style="text-align:right;"><strong>Total Biaya</strong></td>
            <td colspan="4"><strong>Rp. <?= number_format($total_biaya, 0, ',', '.') ?></strong></td>
        </tr>
    </tfoot>
</table>

<br><br>

<!-- Tanda tangan -->
<?php
// Ambil pejabat aktif
$pejabat_ketatausahaan = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM jabatan WHERE nama_jabatan = 'Kepala Bidang Ketatausahaan' AND status = 'Aktif'"));
$pejabat_direktur = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM jabatan WHERE nama_jabatan = 'Direktur' AND status = 'Aktif'"));
$bendahara_barang = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM jabatan WHERE nama_jabatan = 'Bendahara Barang' AND status = 'Aktif'"));
?>

<div class="footer">
    <table width="100%">
        <tr>
            <td style="text-align: center;">
                <p style="font-weight:bold;">Menyetujui,</p>
                <p><strong><?= $pejabat_ketatausahaan['nama_jabatan'] ?? 'Jabatan Tidak Ditemukan' ?></strong></p><br><br>
                <p><u><strong><?= strtoupper($pejabat_ketatausahaan['nama_pejabat'] ?? 'Nama Tidak Ditemukan') ?></strong></u></p>
                <p>NIK. <?= $pejabat_ketatausahaan['nik'] ?? 'NIK Tidak Ditemukan' ?></p>
            </td>
            <td style="text-align: center;">
                <p><strong><?= $pejabat_direktur['nama_jabatan'] ?? 'Jabatan Tidak Ditemukan' ?></strong></p><br><br>
                <p><u><strong><?= strtoupper($pejabat_direktur['nama_pejabat'] ?? 'Nama Tidak Ditemukan') ?></strong></u></p>
                <p>NIK. <?= $pejabat_direktur['nik'] ?? 'NIK Tidak Ditemukan' ?></p>
            </td>
            <td style="text-align: center;">
                <p>Martapura, <?= tgl_indo(date('Y-m-d')) ?></p><br>
                <p><strong>Pembuat,</strong></p>
                <p><strong><?= $bendahara_barang['nama_jabatan'] ?? 'Jabatan Tidak Ditemukan' ?></strong></p><br><br>
                <p><u><strong><?= strtoupper($bendahara_barang['nama_pejabat'] ?? 'Nama Tidak Ditemukan') ?></strong></u></p>
                <p>NIK. <?= $bendahara_barang['nik'] ?? 'NIK Tidak Ditemukan' ?></p>
            </td>
        </tr>
    </table>
</div>

</center>

<?php
function tgl_indo($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}
?>

<script>
    window.print();
</script>
