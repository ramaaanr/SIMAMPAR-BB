<?php
include '../setting/koneksi.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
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

    <h3><u>DATA TANAH</u></h3>

    <br>

    <table class="demo">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Inventaris</th>
                <th>Nama Inventaris</th>
                <th>Alamat</th>
                <th>Tahun Perolehan</th>
                <th>Usia Aset</th>
                <th>Cara Perolehan</th>
                <th>Nomor Sertifikat</th>
                <th>Luas (m²)</th>
                <th>Nilai Aset</th>
                <th>Status Kepemilikan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_tanah = mysqli_query($konek, 
                "SELECT * FROM tanah
                INNER JOIN inventaris ON tanah.id_inventaris = inventaris.id
                ORDER BY tanah.created_at DESC");

            $total_nilai_aset = 0;
            $no = 1;
            $tahun_sekarang = date('Y');

            while ($row = mysqli_fetch_assoc($query_tanah)) {
                $usia_aset = $tahun_sekarang - $row['tahun_perolehan'];
                $total_nilai_aset += $row['nilai_aset'];
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['kode_inventaris']; ?></td>
                    <td><?php echo $row['nama_inventaris']; ?></td>
                    <td><?php echo $row['alamat']; ?></td>
                    <td><?php echo $row['tahun_perolehan']; ?></td>
                    <td><?php echo $usia_aset . ' tahun'; ?></td>
                    <td><?php echo $row['cara_perolehan']; ?></td>
                    <td><?php echo $row['no_sertifikat']; ?></td>
                    <td><?php echo $row['luas'] . ' m²'; ?></td>
                    <td><?php echo 'Rp. ' . number_format($row['nilai_aset'], 0, ',', '.'); ?></td>
                    <td><?php echo $row['status_kepemilikan']; ?></td>
                    <td><?php echo $row['keterangan']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9" style="text-align:right;font-weight:bold;">Total Nilai Aset</td>
                <td style="font-weight:bold;"><?php echo 'Rp. ' . number_format($total_nilai_aset, 0, ',', '.'); ?></td>
                <td colspan="2"></td>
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
