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
    SELECT b.*, i.nama_inventaris, b.no_register 
    FROM barang b
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE DATEDIFF(DATE_ADD(b.tgl_perolehan, INTERVAL b.umur_ekonomis YEAR), CURDATE()) <= 10
    AND b.is_seen = 0
");

$jumlah_notifikasi_aset = mysqli_num_rows($notif_query);

// Notifikasi perbaikan aset dalam 7 hari ke depan
$notif_perbaikan_query = mysqli_query($konek, "
    SELECT p.*, i.nama_inventaris, p.no_register
    FROM perbaikan_aset p
    JOIN inventaris i ON p.id_inventaris = i.id
    WHERE DATEDIFF(p.tgl_mulai, CURDATE()) BETWEEN 0 AND 7
    AND p.is_seen = 0
");

$jumlah_notifikasi_perbaikan = mysqli_num_rows($notif_perbaikan_query);

// Total notifikasi
$jumlah_notifikasi = $jumlah_notifikasi_aset + $jumlah_notifikasi_perbaikan;

//Cek level user
$isUser = $_SESSION['level'] === 'user';
$id_user = $_SESSION['id_user'];

$notif_pengajuan_query = mysqli_query($konek, "
    SELECT * FROM pengajuan 
    WHERE user_id = '$id_user' 
    AND status IN ('disetujui', 'ditolak')
");
$jumlah_notif_pengajuan = mysqli_num_rows($notif_pengajuan_query);


?>

<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="datetime d-flex align-items-center pr-3">
    <i class="fas fa-clock text-primary mr-2" style="font-size: 1rem;"></i>
    <span id="date_time" class="datetime-text"></span>

    <div class="cuaca ml-3 d-flex align-items-center">
    <i class="fas fa-cloud-sun text-warning mr-2" style="font-size: 1rem;"></i>
    <span id="weather_info" class="text-dark small"></span>
        </div>
    </div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">


    <?php if ($_SESSION['level'] === 'admin'): ?>
        
        <!-- Notifikasi Aset Admin-->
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
                aria-labelledby="alertsDropdown"
                style="max-height: 350px; overflow-y: auto;">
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
                                <span class="small text-gray-500"><?php echo $aset['nama_inventaris']; ?> (REG. <?php echo $aset['no_register']; ?>)</span><br>
                                <span class="font-weight-bold text-dark">
                                    <?php if ($expired): ?>
                                        Telah Habis Masa Aset (<?php echo $tgl_habis; ?>)
                                    <?php else: ?>
                                        Sisa <?php echo $sisa_hari; ?> Hari (Habis <?php echo $tgl_habis; ?>)
                                    <?php endif; ?>
                                </span>
                            </div>
                        </a>
                    <?php endwhile; ?>

                    <!-- Notifikasi Perbaikan Aset -->
        <?php if ($jumlah_notifikasi_perbaikan > 0): ?>
            <?php while ($p = mysqli_fetch_assoc($notif_perbaikan_query)): ?>
                <a class="dropdown-item d-flex align-items-center" href="../../data_master/data_aset/perbaikan_aset.php?id=<?php echo $p['id']; ?>">
                    <div class="mr-3">
                        <div class="icon-circle bg-primary">
                            <i class="fas fa-tools text-white"></i>
                        </div>
                    </div>
                    <div>
                        <span class="small text-gray-500"><?php echo $p['nama_inventaris']; ?> (REG. <?php echo $p['no_register']; ?>)</span><br>
                        <span class="font-weight-bold text-dark">
                            Perbaikan dimulai 
                            <?php 
                                $tgl_mulai = new DateTime($p['tgl_mulai']);
                                $hari_lagi = (new DateTime())->diff($tgl_mulai)->days;

                                if ($tgl_mulai->format('Y-m-d') === date('Y-m-d')) {
                                    echo "hari ini";
                                } else {
                                    echo "dalam {$hari_lagi} hari (" . $tgl_mulai->format('Y-m-d') . ")";
                                }
                            ?>
                        </span>
                    </div>
                </a>
            <?php endwhile; ?>
        <?php endif; ?>

                <?php else: ?>
                    <span class="dropdown-item text-center small text-gray-500">Tidak ada notifikasi</span>
                <?php endif; ?>
            </div>
        </li>
        <?php endif; ?>


        <?php if ($isUser): ?>
            <!-- Notifikasi Pengajuan User -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle notif-icon" href="#" id="userNotifDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                <?php if ($jumlah_notif_pengajuan > 0): ?>
                    <span id="notifCount" class="badge badge-danger badge-counter"><?php echo $jumlah_notif_pengajuan; ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                 aria-labelledby="userNotifDropdown"
                 style="max-height: 350px; overflow-y: auto;">
                <h6 class="dropdown-header">Notifikasi Pengajuan</h6>
                <?php if ($jumlah_notif_pengajuan > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($notif_pengajuan_query)): ?>
                        <a class="dropdown-item d-flex align-items-center" href="../../data_master/pengajuan/form_pengajuan.php?id=<?php echo $aset['id']; ?>">
                            <div class="mr-3">
                                <div class="icon-circle bg-<?php echo $row['status'] === 'disetujui' ? 'success' : 'danger'; ?>">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                            </div>
                            <div>
                                <span class="small text-gray-700"><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></span><br>
                                <span class="font-weight-bold text-dark">
                                    Pengajuan Anda <b><?php echo strtoupper($row['status']); ?></b> - <?php echo $row['jenis_pengajuan']; ?>
                                </span>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <span class="dropdown-item text-center small text-gray-500">Tidak ada notifikasi</span>
                <?php endif; ?>
            </div>
        </li>
        <?php endif; ?>
                
                
                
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


.datetime-text {
    font-size: 0.9rem;
    font-weight: 600;
    color: #343a40;
}

</style>

<script>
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


    document.addEventListener('DOMContentLoaded', function () {
    const bell = document.getElementById('userNotifDropdown');
    bell.addEventListener('click', function () {
        // Kirim AJAX ke server untuk set seen = 1
        fetch('../../data_master/pengajuan/mark_seen_pengajuan.php');
        document.getElementById('notifCount')?.remove();
    });
});


function getWeather() {
    const apiKey = '7c13ad8a23e95f00e1d26bbfbba23a06';
    const city = 'Banjarbaru';
    const url = `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            const temp = Math.round(data.main.temp);
            const description = data.weather[0].description;
            const weatherText = `${temp}°C, ${description}`;
            document.getElementById('weather_info').innerText = weatherText;
        })
        .catch(error => {
            document.getElementById('weather_info').innerText = 'Gagal memuat cuaca';
            console.error('Weather error:', error);
        });
}

setInterval(updateTime, 1000);
updateTime();
getWeather(); // panggil sekali saat load

fetch('weather_proxy.php')

</script>

<!-- <script>
function tandaiNotifikasiSudahDilihat() {
    fetch('../../tandai_notifikasi.php') // file untuk update status ke database
        .then(response => response.text())
        .then(data => {
            const badge = document.getElementById('jumlah-notifikasi');
            if (badge) badge.style.display = 'none';
        });
}
</script> -->


<!-- <script>
document.addEventListener('DOMContentLoaded', function () {
    const bellIcon = document.getElementById('alertsDropdown');
    const notifCount = document.getElementById('notifCount');

    if (bellIcon) {
        bellIcon.addEventListener('click', function () {
            fetch('../../data_master/data_aset/mark_seen_notifikasi.php') // sesuaikan path
                .then(() => {
                    notifCount?.remove();
                });
        });
    }
});
</script> -->

