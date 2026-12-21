<?php
include '../setting/koneksi.php';
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
}

// Cek apakah lokasi_id ada dalam URL
if (!isset($_GET['lokasi_id'])) {
    die("Lokasi ID tidak ditemukan.");
}

$lokasi_id = $_GET['lokasi_id'];

// Query untuk mendapatkan data lokasi
$query_lokasi = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$lokasi_id'");
$lokasi = mysqli_fetch_assoc($query_lokasi);

if (!$lokasi) {
    die("Lokasi tidak ditemukan.");
}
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
    <div class="kop-surat">
        <img src="../img/logo-perumda.png" alt="Logo Perusahaan" class="logo-kiri">
        <div class="judul">
            <h2>PERUSAHAAN UMUM DAERAH (PERUMDA)<br> PASAR BAUNTUNG BATUAH</h2>
            <p><i>Kabupaten Banjar, Kalimantan Selatan</i><br>
            <i>Jl. Ahmad Yani No. 1, Martapura, Kalimantan Selatan</i><br>
            <i>0812-3456-7890</i></p>
        </div>
        <img src="../img/logo-kab-banjar.png" alt="Logo Kabupaten" class="logo-kanan">
    </div>
    <div class="line"></div>

    <h3><u>KARTU INVENTARIS RUANGAN (KIR)</u></h3>
    <p>Lokasi : <?php echo strtoupper($lokasi['nama_lokasi']); ?></p>

    <br>

    <table class="demo">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Inventaris</th>
                <th>Nama Inventaris</th>
                <th>No Register</th>
                <th>Merk</th>
                <th>Cara Perolehan</th>
                <th>Tanggal Perolehan</th>
                <th>Satuan</th>
                <th>Harga Perolehan</th>
                <th>Lokasi</th>
                <th>Umur Ekonomis</th>
                <th>Kondisi Barang</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_barang = mysqli_query($konek, 
                "SELECT * FROM barang
                INNER JOIN inventaris ON barang.id_inventaris = inventaris.id
                INNER JOIN lokasi ON barang.id_lokasi = lokasi.id
                WHERE barang.id_lokasi = '$lokasi_id' AND barang.status_barang = 'Aktif'
                ORDER BY barang.created_at DESC");

            $total_harga_perolehan = 0;
            $no = 1;

            while ($row = mysqli_fetch_assoc($query_barang)) {
                $total_harga_perolehan += $row['harga_perolehan'];
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['kode_inventaris']; ?></td>
                    <td><?php echo $row['nama_inventaris']; ?></td>
                    <td><?php echo $row['no_register']; ?></td>
                    <td><?php echo $row['merk']; ?></td>
                    <td><?php echo $row['cara_perolehan']; ?></td>
                    <td><?php echo $row['tgl_perolehan']; ?></td>
                    <td><?php echo $row['satuan']; ?></td>
                    <td><?php echo 'Rp. ' . number_format($row['harga_perolehan'], 0, ',', '.'); ?></td>
                    <td><?php echo $row['nama_lokasi']; ?></td>
                    <td><?php echo $row['umur_ekonomis'] . ' Tahun'; ?></td>
                    <td><?php echo $row['kondisi_barang']; ?></td>
                    <td><?php echo $row['status_barang']; ?></td>
                    <td><?php echo $row['keterangan']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" style="text-align:right;font-weight:bold;">Total Harga Perolehan</td>
                <td style="font-weight:bold;"><?php echo 'Rp. ' . number_format($total_harga_perolehan, 0, ',', '.'); ?></td>
                <td colspan="5"></td>
            </tr>
        </tfoot>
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
function tgl_indo($tanggal) {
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
