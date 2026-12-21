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

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
$isAdmin = ($userInfo && $userInfo['level'] === 'admin');
$isApprover = in_array($userInfo['peran_approval'] ?? null, ['l1', 'l2'], true);
if (!$isAdmin && !$isApprover && (int) $data['diajukan_oleh'] !== $idUser) {
    http_response_code(403);
    die('Akses ditolak: Anda tidak berhak mencetak Berita Acara ini.');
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

require '../../vendor/fpdf/fpdf.php';

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

// Kop Surat Resmi (sesuai cetak_buku_induk_inventaris.php)
$logoKiri = realpath(__DIR__ . '/../../img/logo-perumda.png');
$logoKanan = realpath(__DIR__ . '/../../img/logo-kab-banjar.png');
if ($logoKiri && file_exists($logoKiri)) {
    $pdf->Image($logoKiri, 12, 10, 26);
}
if ($logoKanan && file_exists($logoKanan)) {
    $pdf->Image($logoKanan, 176, 11, 20);
}

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 6, 'PERUSAHAAN UMUM DAERAH (PERUMDA)', 0, 1, 'C');
$pdf->Cell(0, 6, 'PASAR BAUNTUNG BATUAH', 0, 1, 'C');
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 4.5, 'Kabupaten Banjar, Kalimantan Selatan', 0, 1, 'C');
$pdf->Cell(0, 4.5, 'Jl. Ahmad Yani No. 1, Martapura, Kalimantan Selatan', 0, 1, 'C');
$pdf->Cell(0, 4.5, '0812-3456-7890', 0, 1, 'C');

$lineY = max($pdf->GetY() + 3, 38);
$pdf->SetLineWidth(0.8);
$pdf->Line(10, $lineY, 200, $lineY);
$pdf->SetLineWidth(0.2);
$pdf->SetY($lineY + 5);

$pdf->SetFont('Arial', 'B', 13);
$pdf->Cell(0, 7, 'BERITA ACARA PEMUSNAHAN ASET', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5.5, 'Nomor BA: ' . $data['nomor_ba'], 0, 1, 'C');
$pdf->Cell(0, 5.5, 'Nomor Keputusan: ' . ($data['nomor_keputusan'] ?: '-'), 0, 1, 'C');
$pdf->Ln(4);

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
    $pdf->SetFont('Arial', 'B', 9.5);
    $pdf->Cell(48, 6.5, $r[0], 1, 0);
    $pdf->SetFont('Arial', '', 9.5);
    $pdf->MultiCell(0, 6.5, (string) $r[1], 1);
}

$pdf->Ln(4);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 6, 'Lampiran Foto:', 0, 1);

$fotoList = [];
while ($f = $fotos->fetch_assoc()) {
    $fullPath = realpath(__DIR__ . '/../../' . $f['path']);
    if ($fullPath && file_exists($fullPath)) {
        $fotoList[] = ['path' => $fullPath, 'ket' => $f['keterangan'] ?: 'Foto lampiran'];
    }
}

// Grid foto: maksimal 2 foto per baris dengan ukuran kotak fix & rata tengah
$boxW = 65;
$boxH = 38;
$gap = 14;
$chunks = array_chunk($fotoList, 2);
foreach ($chunks as $pair) {
    if ($pdf->GetY() + $boxH + 10 > 240) {
        $pdf->AddPage();
    }
    $rowY = $pdf->GetY() + 2;
    $countInRow = count($pair);
    $totalW = ($countInRow * $boxW) + (($countInRow - 1) * $gap);
    $startX = (210 - $totalW) / 2;

    foreach ($pair as $idx => $item) {
        $cellX = $startX + ($idx * ($boxW + $gap));
        $imgInfo = @getimagesize($item['path']);
        if ($imgInfo && $imgInfo[0] > 0 && $imgInfo[1] > 0) {
            $ratio = min($boxW / $imgInfo[0], $boxH / $imgInfo[1]);
            $drawW = $imgInfo[0] * $ratio;
            $drawH = $imgInfo[1] * $ratio;
            $imgX = $cellX + (($boxW - $drawW) / 2);
            $imgY = $rowY + (($boxH - $drawH) / 2);
            $pdf->Image($item['path'], $imgX, $imgY, $drawW, $drawH);
        } else {
            $pdf->Image($item['path'], $cellX, $rowY, $boxW, $boxH);
        }

        $pdf->SetXY($cellX, $rowY + $boxH + 1);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell($boxW, 5, $item['ket'], 0, 0, 'C');
    }
    $pdf->SetY($rowY + $boxH + 8);
}

$pdf->Ln(4);
if ($pdf->GetY() > 245) {
    $pdf->AddPage();
}
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(63, 6, 'Penyetuju L1,', 0, 0, 'C');
$pdf->Cell(63, 6, 'Penyetuju L2,', 0, 0, 'C');
$pdf->Cell(63, 6, 'Pelaksana (Admin),', 0, 1, 'C');
$pdf->Ln(16);
$pdf->Cell(63, 6, '( ' . $approvers[1] . ' )', 0, 0, 'C');
$pdf->Cell(63, 6, '( ' . $approvers[2] . ' )', 0, 0, 'C');
$pdf->Cell(63, 6, '( __________________ )', 0, 1, 'C');

$pdf->Output('I', 'BA_Pemusnahan_' . $data['id'] . '.pdf');
