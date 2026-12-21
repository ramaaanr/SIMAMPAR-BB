<?php
include '../setting/koneksi.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
}

$user_id = $_SESSION['id_user']; // Ambil ID user yang sedang login

// Ambil nama user dari database
$query_user = mysqli_query($konek, "SELECT nama FROM user WHERE id = '$user_id'");
$data_user = mysqli_fetch_assoc($query_user);
$nama_user = $data_user ? strtoupper($data_user['nama']) : 'USER TIDAK DITEMUKAN';
?>

<style>
    /* Styling untuk kop surat */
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
    left: 20px; /* Geser ke kiri */
    top: 8px;  /* Geser ke atas */
    width: 130px; /* Ukuran logo */
    height: auto;
}

.kop-surat .logo-kanan {
    position: absolute;
    right: 20px; /* Geser ke kanan */
    top: 10px;  /* Geser ke atas */
    width: 90px; /* Ukuran logo */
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

    /* Styling untuk tabel laporan */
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
    <!-- Bagian Kop Surat -->
<div class="kop-surat">
    <img src="../img/logo-perumda.png" alt="Logo Perusahaan" class="logo-kiri"> <!-- Logo di kiri -->
    <div class="judul">
        <h2>PERUSAHAAN UMUM DAERAH (PERUMDA)<br>
            PASAR BAUNTUNG BATUAH</h2>
        <p><i>Kabupaten Banjar, Kalimantan Selatan</i><br>
        <i>Jl. Ahmad Yani No. 1, Martapura, Kalimantan Selatan</i>
        <br>
        <i>0812-3456-7890</i></p>
    </div>
    <img src="../img/logo-kab-banjar.png" alt="Logo Kabupaten" class="logo-kanan"> <!-- Logo di kanan -->
</div>
<div class="line"></div> <!-- Garis pembatas -->    
<u><h3>LAPORAN PENGAJUAN (<?php echo $nama_user; ?>)</h3></u>
<br>

    <table class="table table-striped table-bordered mt-3 table-responsive demo" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pengaju</th>
                <th>Jenis Pengajuan</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Status</th>
                <th>Tanggal Pengajuan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_pengajuan = mysqli_query($konek, 
                "SELECT pengajuan.*, user.nama FROM pengajuan 
                JOIN user ON pengajuan.user_id = user.id 
                ORDER BY pengajuan.created_at DESC"
            );

            $no = 1;
            while ($row = mysqli_fetch_array($query_pengajuan)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['jenis_pengajuan']; ?></td>
                    <td><?php echo $row['deskripsi']; ?></td>
                    <td>
                        <?php
                        if (!empty($row['gambar'])) {
                            echo "<img src='../img/{$row['gambar']}' width='200' height='200'>";
                        } else {
                            echo "Tidak ada foto";
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        if ($row['status'] == 'pending') {
                            echo "<span style='color: orange; font-weight: bold;'>Menunggu</span>";
                        } elseif ($row['status'] == 'ditolak') {
                            echo "<span style='color: red; font-weight: bold;'>Ditolak</span>";
                        } elseif ($row['status'] == 'disetujui') {
                            echo "<span style='color: green; font-weight: bold;'>Disetujui</span>";
                        } else {
                            echo "<span style='color: grey; font-weight: bold;'>{$row['status']}</span>";
                        }
                        ?>
                    </td>
                    <td><?php echo($row['created_at']); ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <br>

    <!-- Bagian tanda tangan pejabat -->
    <div class="footer">
        <table width="100%">
            <tr>
                <?php
                // Ambil pejabat terkait
                $query_kepala = mysqli_query($konek, "SELECT * FROM jabatan WHERE nama_jabatan = 'Kepala Bidang Ketatausahaan' AND status = 'Aktif'");
                $kepala = mysqli_fetch_array($query_kepala);

                $query_direktur = mysqli_query($konek, "SELECT * FROM jabatan WHERE nama_jabatan = 'Direktur' AND status = 'Aktif'");
                $direktur = mysqli_fetch_array($query_direktur);

                $query_bendahara = mysqli_query($konek, "SELECT * FROM jabatan WHERE nama_jabatan = 'Bendahara Barang' AND status = 'Aktif'");
                $bendahara = mysqli_fetch_array($query_bendahara);
                ?>

                <td style="text-align: center;">
                    <p><strong>Menyetujui,</strong></p>
                    <p><strong><?php echo $kepala ? $kepala['nama_jabatan'] : 'Jabatan tidak ditemukan'; ?></strong></p>
                    <br><br>
                <p style="font-weight:bold;">
                    <p><strong><u><?php echo $kepala ? strtoupper($kepala['nama_pejabat']) : 'Nama tidak ditemukan'; ?></u></strong></p>
                    <p>NIK. <?php echo $kepala ? $kepala['nik'] : 'NIK tidak ditemukan'; ?></p>
                </td>

                <td style="text-align: center;">
                    <p><strong><?php echo $direktur ? $direktur['nama_jabatan'] : 'Jabatan tidak ditemukan'; ?></strong></p>
                    <br><br>
                <p style="font-weight:bold;">
                    <p><strong><u><?php echo $direktur ? strtoupper($direktur['nama_pejabat']) : 'Nama tidak ditemukan'; ?></u></strong></p>
                    <p>NIK. <?php echo $direktur ? $direktur['nik'] : 'NIK tidak ditemukan'; ?></p>
                </td>

                <td style="text-align: center;">
                    <p><strong>Martapura, <?php echo tgl_indo(date('Y-m-d')); ?></strong></p>
                    <br>
                    <p><strong>Pembuat,</strong></p>
                    <p><strong><?php echo $bendahara ? $bendahara['nama_jabatan'] : 'Jabatan tidak ditemukan'; ?></strong></p>
                    <br><br>
                    <p><strong><u><?php echo $bendahara ? strtoupper($bendahara['nama_pejabat']) : 'Nama tidak ditemukan'; ?></u></strong></p>
                    <p>NIK. <?php echo $bendahara ? $bendahara['nik'] : 'NIK tidak ditemukan'; ?></p>
                </td>
            </tr>
        </table>
    </div>

</center>

<?php
function tgl_indo($tanggal)
{
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>

<script>
    window.print();
</script>
