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

<u><h3>LAPORAN DATA ASET BERJALAN</h3></u>

<br>

<!-- Data Barang -->
<h4><u>DATA BARANG</u></h4>
<table class="table table-stripped table-bordered mt-3 table-responsive demo" width="100%">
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
            <th>Sisa Umur Aset</th>
            <th>Kondisi Barang</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Mengambil semua data dari tabel barang dan inventaris menggunakan JOIN
        $query_barang = mysqli_query($konek, 
        " SELECT * FROM barang
        INNER JOIN inventaris ON barang.id_inventaris = inventaris.id
        INNER JOIN lokasi ON barang.id_lokasi = lokasi.id
        ORDER BY barang.created_at DESC
        ");
        $no = 1;

    while ($row = mysqli_fetch_array($query_barang)) {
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
            <td><?php echo 'Rp.' . number_format($row['harga_perolehan'], 0, ',', '.'); ?></td>
            <td><?php echo $row['nama_lokasi']; ?></td>
            <td><?php echo $row['umur_ekonomis'] . ' Tahun'; ?></td>
            <?php
                $tgl_perolehan = new DateTime($row['tgl_perolehan']);
                $today = new DateTime();
                $umur_aset = $tgl_perolehan->diff($today)->y;

                $umur_ekonomis = (int)$row['umur_ekonomis'];
                $sisa_umur = $umur_ekonomis - $umur_aset;

                $tgl_habis = $tgl_perolehan->modify("+$umur_ekonomis years")->format('Y-m-d');

                if ($sisa_umur <= 0) {
                    $keterangan_umur = "<span class='text-danger fw-bold'>Habis sejak $tgl_habis</span>";
                } else {
                    $keterangan_umur = "<span class='text-success fw-bold'>Sisa {$sisa_umur} Tahun, habis pada <span class='fw-semibold'>$tgl_habis</span>";
                }
            ?>
            <td><?php echo $keterangan_umur; ?></td>

                
                <td><?php echo $row['kondisi_barang']; ?></td>
                <td><?php echo $row['status_barang']; ?> </td>
                <td><?php echo $row['keterangan']; ?></td>
                </tr>
            <?php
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
