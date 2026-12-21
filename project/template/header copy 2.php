<?php
include '../../setting/koneksi.php';

// Cek apakah session belum aktif, baru jalankan session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
}

// Ambil data aset yang sisa umur kurang dari atau sama dengan 10 hari
$notif_query = mysqli_query($konek, "
    SELECT b.*, i.nama_inventaris 
    FROM barang b
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE DATEDIFF(DATE_ADD(b.tgl_perolehan, INTERVAL b.umur_ekonomis YEAR), CURDATE()) <= 10
");

$jumlah_notifikasi = mysqli_num_rows($notif_query);
?>

<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="datetime">
        <span id="date_time" class="text-dark small"></span>
    </div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Notifikasi Aset -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle notif-icon" href="#" id="alertsDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                <?php if ($jumlah_notifikasi > 0): ?>
                    <span id="notifCount" class="badge badge-danger badge-counter"><?php echo $jumlah_notifikasi; ?></span>
                <?php endif; ?>
            </a>
            <!-- Dropdown - Alerts -->
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                 aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">Notifikasi</h6>
                <?php if ($jumlah_notifikasi > 0): ?>
                    <?php
                    mysqli_data_seek($notif_query, 0); // Reset pointer untuk while
                    while ($aset = mysqli_fetch_assoc($notif_query)):
                        $tgl_habis = date('Y-m-d', strtotime($aset['tgl_perolehan'] . " +{$aset['umur_ekonomis']} years"));
                        $sisa_hari = (new DateTime())->diff(new DateTime($tgl_habis))->days;
                        $expired = (new DateTime($tgl_habis)) < new DateTime();
                    ?>
                        <a class="dropdown-item d-flex align-items-center" href="../../data_master/data_aset/aset_berjalan.php?id=<?php echo $aset['id']; ?>">
                            <div class="mr-3">
                                <div class="icon-circle bg-<?php echo $expired ? 'danger' : 'warning'; ?>">
                                    <i class="fas fa-exclamation-triangle text-white"></i>
                                </div>
                            </div>
                            <div>
                                <span class="small text-gray-500"><?php echo $aset['nama_inventaris']; ?></span><br>
                                <span class="font-weight-bold text-dark">
                                    <?php if ($expired): ?>
                                        Telah habis masa aset (<?php echo $tgl_habis; ?>)
                                    <?php else: ?>
                                        Sisa <?php echo $sisa_hari; ?> hari (habis <?php echo $tgl_habis; ?>)
                                    <?php endif; ?>
                                </span>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <span class="dropdown-item text-center small text-gray-500">Tidak ada notifikasi</span>
                <?php endif; ?>
            </div>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Info Pengguna -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-custom small">Selamat Datang, <b><?php echo $_SESSION['username']; ?></b>.</span>
                <img class="img-profile rounded-circle" src="../../img/logo-ava.jpg">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <a class="dropdown-item" href="../login/logout.php" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>

    </ul>
</nav>
<!-- End of Topbar -->

<style>
.notif-icon i.fas.fa-bell {
    color: #4e73df;
}



.notif-icon:hover i.fas.fa-bell {
    color:rgb(36, 54, 106) !important;
}
</style>

<script>
    // Untuk waktu sekarang jika dibutuhkan
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleString('id-ID', {
            weekday: 'long', year: 'numeric', month: 'long',
            day: 'numeric', hour: '2-digit', minute: '2-digit'
        });
        document.getElementById('date_time').innerText = timeString;
    }
    setInterval(updateTime, 1000);
    updateTime();



    // Scroll dan highlight baris jika parameter ID diberikan
    const params = new URLSearchParams(window.location.search);
    const targetId = params.get('id');

    if (targetId) {
        const targetRow = document.getElementById('barang-' + targetId);
        if (targetRow) {
            targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            targetRow.style.backgroundColor = '#fff3cd'; // warna kuning highlight
            setTimeout(() => {
                targetRow.style.backgroundColor = ''; // reset warna setelah 3 detik
            }, 3000);
        }
    }



    document.addEventListener('DOMContentLoaded', function () {
        const bellIcon = document.getElementById('alertsDropdown');
        const notifCount = document.getElementById('notifCount');

        if (bellIcon && notifCount) {
            bellIcon.addEventListener('click', function () {
                notifCount.style.display = 'none'; // sembunyikan badge
            });
        }
    });
</script>
