<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';

requireLogin();
requirePost();
verifyCsrf();

$idPemusnahan = isset($_POST['id_pemusnahan']) ? (int) $_POST['id_pemusnahan'] : 0;
$tingkat = isset($_POST['tingkat']) ? (int) $_POST['tingkat'] : 0;
$keputusan = $_POST['keputusan'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');
$nomorKeputusan = trim($_POST['nomor_keputusan'] ?? '');
$idUser = (int) $_SESSION['id_user'];

if ($idPemusnahan <= 0 || !in_array($tingkat, [1, 2], true) || !in_array($keputusan, ['disetujui', 'ditolak'], true)) {
    http_response_code(400);
    die('Parameter persetujuan tidak valid.');
}

$peran = getUserPeranApproval($konek, $idUser);
$expectedPeran = $tingkat === 1 ? 'l1' : 'l2';
if ($peran !== $expectedPeran) {
    http_response_code(403);
    die('Akses ditolak: Anda tidak memiliki peran approval ' . strtoupper($expectedPeran) . '.');
}

if ($keputusan === 'ditolak' && $catatan === '') {
    echo "<script>alert('Penolakan wajib disertai alasan pada kolom catatan.'); window.location='detail.php?id=$idPemusnahan';</script>";
    exit();
}

if ($tingkat === 2 && $keputusan === 'disetujui' && $nomorKeputusan === '') {
    echo "<script>alert('Nomor keputusan wajib diisi oleh penyetuju L2.'); window.location='detail.php?id=$idPemusnahan';</script>";
    exit();
}

$pengajuId = 0;
$konek->begin_transaction();
try {
    $stmtLock = $konek->prepare("SELECT id, diajukan_oleh, status FROM pemusnahan WHERE id = ? FOR UPDATE");
    $stmtLock->bind_param('i', $idPemusnahan);
    $stmtLock->execute();
    $row = $stmtLock->get_result()->fetch_assoc();

    if (!$row) {
        throw new RuntimeException('Data pengajuan tidak ditemukan.');
    }

    $pengajuId = (int) $row['diajukan_oleh'];
    if ($pengajuId === $idUser) {
        throw new RuntimeException('Pengaju tidak boleh menyetujui pengajuannya sendiri.');
    }

    if ($tingkat === 1 && $row['status'] !== 'diajukan') {
        throw new RuntimeException('Status pengajuan tidak valid untuk persetujuan L1.');
    }
    if ($tingkat === 2 && $row['status'] !== 'disetujui_l1') {
        throw new RuntimeException('Persetujuan L2 tidak dapat mendahului L1.');
    }

    if ($tingkat === 2) {
        $stmtL1 = $konek->prepare("SELECT id_user FROM pemusnahan_approval WHERE id_pemusnahan = ? AND tingkat = 1 LIMIT 1");
        $stmtL1->bind_param('i', $idPemusnahan);
        $stmtL1->execute();
        $l1 = $stmtL1->get_result()->fetch_assoc();
        if ($l1 && (int) $l1['id_user'] === $idUser) {
            throw new RuntimeException('Penyetuju L1 dan L2 harus orang yang berbeda.');
        }
    }

    $stmtApp = $konek->prepare("INSERT INTO pemusnahan_approval (id_pemusnahan, tingkat, id_user, keputusan, catatan) VALUES (?, ?, ?, ?, ?)");
    $stmtApp->bind_param('iiiss', $idPemusnahan, $tingkat, $idUser, $keputusan, $catatan);
    $stmtApp->execute();

    $newStatus = $keputusan === 'ditolak' ? 'ditolak' : ($tingkat === 1 ? 'disetujui_l1' : 'disetujui_l2');

    if ($tingkat === 2 && $keputusan === 'disetujui') {
        $stmtUpd = $konek->prepare("UPDATE pemusnahan SET status = ?, nomor_keputusan = ? WHERE id = ? AND status = 'disetujui_l1'");
        $stmtUpd->bind_param('ssi', $newStatus, $nomorKeputusan, $idPemusnahan);
    } else {
        $expectedPrev = $tingkat === 1 ? 'diajukan' : 'disetujui_l1';
        $stmtUpd = $konek->prepare("UPDATE pemusnahan SET status = ? WHERE id = ? AND status = ?");
        $stmtUpd->bind_param('sis', $newStatus, $idPemusnahan, $expectedPrev);
    }
    $stmtUpd->execute();
    if ($stmtUpd->affected_rows !== 1) {
        throw new RuntimeException('Status pengajuan sudah berubah, silakan muat ulang.');
    }

    $konek->commit();

    // Kirim notifikasi setelah commit berhasil (kegagalan tidak menggagalkan approval)
    if ($keputusan === 'ditolak') {
        kirimNotifikasi($konek, $pengajuId, "Pengajuan pemusnahan #$idPemusnahan ditolak pada tahap L$tingkat. Alasan: $catatan");
    } elseif ($tingkat === 1) {
        kirimNotifikasi($konek, $pengajuId, "Pengajuan pemusnahan #$idPemusnahan telah disetujui L1 dan menunggu persetujuan L2.");
        $stmtL2Users = $konek->prepare("SELECT id FROM user WHERE peran_approval = 'l2' AND id != ? AND id != ?");
        $stmtL2Users->bind_param('ii', $pengajuId, $idUser);
        $stmtL2Users->execute();
        $resL2 = $stmtL2Users->get_result();
        while ($u = $resL2->fetch_assoc()) {
            kirimNotifikasi($konek, (int) $u['id'], "Pengajuan pemusnahan #$idPemusnahan menunggu persetujuan L2 Anda.");
        }
    } elseif ($tingkat === 2) {
        kirimNotifikasi($konek, $pengajuId, "Pengajuan pemusnahan #$idPemusnahan telah disetujui L2 (No. Keputusan: $nomorKeputusan) dan siap dilaksanakan admin.");
    }

    catatAktivitas("Approval L$tingkat ($keputusan) pemusnahan ID: $idPemusnahan");
    echo "<script>alert('Keputusan persetujuan L$tingkat berhasil disimpan.'); window.location='detail.php?id=$idPemusnahan';</script>";
} catch (Throwable $ex) {
    $konek->rollback();
    $msg = addslashes($ex->getMessage());
    echo "<script>alert('Gagal memproses persetujuan: $msg'); window.location='detail.php?id=$idPemusnahan';</script>";
}
