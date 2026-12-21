<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die('ID pemusnahan tidak valid.');
}

$stmt = $konek->prepare("
    SELECT p.*, b.no_register, b.merk, b.harga_perolehan, b.tgl_perolehan,
           i.kode_inventaris, i.nama_inventaris, l.nama_lokasi, u.nama AS nama_pengaju
    FROM pemusnahan p
    JOIN barang b ON p.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    LEFT JOIN lokasi l ON b.id_lokasi = l.id
    JOIN user u ON p.diajukan_oleh = u.id
    WHERE p.id = ? AND p.status = 'dimusnahkan'
    LIMIT 1
");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) {
    die('Berita Acara hanya tersedia untuk pengajuan yang sudah berstatus dimusnahkan.');
}

$stmtApp = $konek->prepare("
    SELECT a.tingkat, u.nama
    FROM pemusnahan_approval a
    JOIN user u ON a.id_user = u.id
    WHERE a.id_pemusnahan = ? AND a.keputusan = 'disetujui'
    ORDER BY a.tingkat ASC
");
$stmtApp->bind_param('i', $id);
$stmtApp->execute();
$appRes = $stmtApp->get_result();
$approvers = [1 => '-', 2 => '-'];
while ($ap = $appRes->fetch_assoc()) {
    $approvers[(int) $ap['tingkat']] = $ap['nama'];
}

$stmtFoto = $konek->prepare("SELECT path, keterangan FROM pemusnahan_foto WHERE id_pemusnahan = ? ORDER BY id ASC");
$stmtFoto->bind_param('i', $id);
$stmtFoto->execute();
$fotos = $stmtFoto->get_result();

require '../../cetak_laporan/fpdf/fpdf.php';

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, 'BERITA ACARA PEMUSNAHAN ASET', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Nomor BA: ' . $data['nomor_ba'], 0, 1, 'C');
$pdf->Cell(0, 6, 'Nomor Keputusan: ' . ($data['nomor_keputusan'] ?: '-'), 0, 1, 'C');
$pdf->Ln(6);

$rows = [
    ['Tanggal Pemusnahan', $data['tanggal_pemusnahan']],
    ['Nama Barang', $data['nama_inventaris'] . ' (' . $data['merk'] . ')'],
    ['Kode / No. Register', $data['kode_inventaris'] . ' / ' . $data['no_register']],
    ['Lokasi', $data['nama_lokasi'] ?: '-'],
    ['Metode Pemusnahan', $data['metode']],
    ['Alasan', $data['alasan']],
    ['Pengaju', $data['nama_pengaju']],
    ['Penyetuju L1', $approvers[1]],
    ['Penyetuju L2', $approvers[2]],
];

foreach ($rows as $r) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(50, 7, $r[0], 1, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->MultiCell(0, 7, (string) $r[1], 1);
}

$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 7, 'Lampiran Foto:', 0, 1);
while ($f = $fotos->fetch_assoc()) {
    $fullPath = realpath(__DIR__ . '/../../' . $f['path']);
    if ($fullPath && file_exists($fullPath)) {
        if ($pdf->GetY() > 220) {
            $pdf->AddPage();
        }
        $pdf->Image($fullPath, $pdf->GetX(), $pdf->GetY(), 60);
        $pdf->Ln(48);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(0, 5, $f['keterangan'] ?: 'Foto lampiran', 0, 1);
        $pdf->Ln(2);
    }
}

$pdf->Ln(8);
if ($pdf->GetY() > 235) {
    $pdf->AddPage();
}
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(63, 6, 'Penyetuju L1,', 0, 0, 'C');
$pdf->Cell(63, 6, 'Penyetuju L2,', 0, 0, 'C');
$pdf->Cell(63, 6, 'Pelaksana (Admin),', 0, 1, 'C');
$pdf->Ln(18);
$pdf->Cell(63, 6, '( ' . $approvers[1] . ' )', 0, 0, 'C');
$pdf->Cell(63, 6, '( ' . $approvers[2] . ' )', 0, 0, 'C');
$pdf->Cell(63, 6, '( __________________ )', 0, 1, 'C');

$pdf->Output('I', 'BA_Pemusnahan_' . $data['id'] . '.pdf');
