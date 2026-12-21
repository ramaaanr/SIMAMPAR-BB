<?php
include '../setting/koneksi.php';
session_start();

// Cek login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit;
}?>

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

<u><h3>LAPORAN DATA ASET TETAP</h3></u>

<br>

<!-- Data Tanah -->
<h4><u>DATA TANAH</u></h4>
<table class="table table-stripped table-bordered mt-3 table-responsive demo" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Inventaris</th>
            <th>Nama Inventaris</th>
            <th>Alamat</th>
            <th>Tahun</th>
            <th>Usia</th>
            <th>Cara Perolehan</th>
            <th>No Sertifikat</th>
            <th>Luas</th>
            <th>Nilai</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query_tanah = mysqli_query($konek, 
            "SELECT * FROM tanah 
            INNER JOIN inventaris ON tanah.id_inventaris = inventaris.id 
            ORDER BY tanah.created_at DESC");
        $no = 1;
        $tahun_sekarang = date('Y');
        while ($row = mysqli_fetch_array($query_tanah)) {
            $usia = $tahun_sekarang - $row['tahun_perolehan'];
            echo "<tr>
                <td>{$no}</td>
                <td>{$row['kode_inventaris']}</td>
                <td>{$row['nama_inventaris']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['tahun_perolehan']}</td>
                <td>{$usia} tahun</td>
                <td>{$row['cara_perolehan']}</td>
                <td>{$row['no_sertifikat']}</td>
                <td>{$row['luas']} m²</td>
                <td>Rp. " . number_format($row['nilai_aset'], 0, ',', '.') . "</td>
                <td>{$row['status_kepemilikan']}</td>
                <td>{$row['keterangan']}</td>
            </tr>";
            $no++;
        }
        ?>
    </tbody>
</table>

<br>

<!-- Data Bangunan -->
<h4><u>DATA BANGUNAN</u></h4>
<table class="table table-stripped table-bordered mt-3 table-responsive demo" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Inventaris</th>
            <th>Nama Inventaris</th>
            <th>Alamat</th>
            <th>Tahun</th>
            <th>Usia</th>
            <th>Cara Perolehan</th>
            <th>Luas</th>
            <th>Nilai</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query_bangunan = mysqli_query($konek, 
            "SELECT * FROM bangunan 
            INNER JOIN inventaris ON bangunan.id_inventaris = inventaris.id 
            ORDER BY bangunan.created_at DESC");
        $no = 1;
        while ($row = mysqli_fetch_array($query_bangunan)) {
            $usia = $tahun_sekarang - $row['tahun_perolehan'];
            echo "<tr>
                <td>{$no}</td>
                <td>{$row['kode_inventaris']}</td>
                <td>{$row['nama_inventaris']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['tahun_perolehan']}</td>
                <td>{$usia} tahun</td>
                <td>{$row['cara_perolehan']}</td>
                <td>{$row['luas']} m²</td>
                <td>Rp. " . number_format($row['nilai_aset'], 0, ',', '.') . "</td>
                <td>{$row['kondisi']}</td>
                <td>{$row['status_kepemilikan']}</td>
                <td>{$row['keterangan']}</td>
            </tr>";
            $no++;
        }
        ?>
    </tbody>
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
                <p style="font-weight:bold;">Martapura, <?= tgl_indo(date('Y-m-d')) ?></p><br>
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
