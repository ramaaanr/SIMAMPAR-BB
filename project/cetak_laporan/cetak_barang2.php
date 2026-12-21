<?php
include '../setting/koneksi.php';
session_start();

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}
?>

<style>
    .demo {
        border: 1px solid;
        border-collapse: collapse;
        padding: 5px;
    }

    .demo th, .demo td {
        border: 1px solid;
        padding: 5px;
        text-align: center;
    }
</style>
<center>
    <h3>BUKU INDUK INVENTARIS TAHUN 2010 s.d. 2024</h3>
    <div class="header">
        <table width="100%">
            <tr style="font-weight:bold;">
                <td>ENTITAS</td>
                <td>: PERUMDA. PASAR BAUNTUNG BATUAH</td>
            </tr>
            <tr style="font-weight:bold;">
                <td>KABUPATEN</td>
                <td>: BANJAR</td>
            </tr>
            <tr style="font-weight:bold;">
                <td>PROVINSI</td>
                <td>: KALIMANTAN SELATAN</td>
            </tr>
        </table>
    </div>
        <table class="table table-stripped table-bordered mt-3 table-responsive demo" width="100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Inventaris</th>
                    <th>Nama Inventaris</th>
                    <th>Alamat</th>
                    <th>Tahun Perolehan</th>
                    <th>Cara Perolehan</th>
                    <th>No Sertifikat</th>
                    <th>Luas</th>
                    <th>Nilai Aset</th>
                    <th>Kondisi Barang</th>
                    <th>Status Kepemilikan</th>
                    <th>Keterangan</th>
                    <th>Jenis Aset</th> <!-- Kolom penanda apakah dari tanah atau bangunan -->
                    <th>File Dokumen</th> <!-- Khusus untuk tanah -->
                </tr>
            </thead>
            <tbody>
                <?php
                // Mengambil data dari tabel barang, inventaris, lokasi, tanah, dan bangunan
                $query_inventaris = mysqli_query($konek, 
                "SELECT barang.id_inventaris, barang., barang.kondisi_barang, lokasi.nama_lokasi, 
                tanah.alamat AS alamat_tanah, tanah.tahun_perolehan AS tahun_perolehan_tanah, 
                tanah.cara_perolehan AS cara_perolehan_tanah, tanah.nomor_sertifikat AS nomor_sertifikat_tanah, 
                tanah.luas AS luas_tanah, tanah.nilai_aset AS nilai_aset_tanah, tanah.status_kepemilikan AS status_kepemilikan_tanah, 
                tanah.keterangan AS keterangan_tanah, tanah.file_dokumen, 
                bangunan.alamat AS alamat_bangunan, bangunan.tahun_perolehan AS tahun_perolehan_bangunan, 
                bangunan.cara_perolehan AS cara_perolehan_bangunan, bangunan.nomor_sertifikat AS nomor_sertifikat_bangunan, 
                bangunan.luas AS luas_bangunan, bangunan.nilai_aset AS nilai_aset_bangunan, 
                bangunan.status_kepemilikan AS status_kepemilikan_bangunan, bangunan.keterangan AS keterangan_bangunan 
                FROM barang 
                LEFT JOIN inventaris ON barang.id_inventaris = inventaris.id 
                LEFT JOIN lokasi ON barang.id_lokasi = lokasi.id 
                LEFT JOIN tanah ON barang.id_inventaris = tanah.id_inventaris 
                LEFT JOIN bangunan ON barang.id_inventaris = bangunan.id_inventaris 
                ORDER BY barang.created_at DESC");

                $no = 1;
                while ($row = mysqli_fetch_array($query_inventaris)) {
                    // Memisahkan data tanah dan bangunan (cek jika ada data di tabel tanah atau bangunan)
                    $is_tanah = !empty($row['alamat_tanah']);
                    $is_bangunan = !empty($row['alamat_bangunan']);
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['id_inventaris']; ?></td>

                        <!-- Alamat -->
                        <td><?php echo $is_tanah ? $row['alamat_tanah'] : $row['alamat_bangunan']; ?></td>

                        <!-- Tahun Perolehan -->
                        <td><?php echo $is_tanah ? $row['tahun_perolehan_tanah'] : $row['tahun_perolehan_bangunan']; ?></td>

                        <!-- Cara Perolehan -->
                        <td><?php echo $is_tanah ? $row['cara_perolehan_tanah'] : $row['cara_perolehan_bangunan']; ?></td>

                        <!-- Nomor Sertifikat -->
                        <td><?php echo $is_tanah ? $row['nomor_sertifikat_tanah'] : $row['nomor_sertifikat_bangunan']; ?></td>

                        <!-- Luas -->
                        <td><?php echo $is_tanah ? $row['luas_tanah'] : $row['luas_bangunan']; ?></td>

                        <!-- Nilai Aset -->
                        <td><?php echo $is_tanah ? $row['nilai_aset_tanah'] : $row['nilai_aset_bangunan']; ?></td>

                        <!-- Kondisi Barang (khusus bangunan) -->
                        <td><?php echo $is_bangunan ? $row['kondisi_barang'] : '-'; ?></td>

                        <!-- Status Kepemilikan -->
                        <td><?php echo $is_tanah ? $row['status_kepemilikan_tanah'] : $row['status_kepemilikan_bangunan']; ?></td>

                        <!-- Keterangan -->
                        <td><?php echo $is_tanah ? $row['keterangan_tanah'] : $row['keterangan_bangunan']; ?></td>

                        <!-- Jenis Aset -->
                        <td><?php echo $is_tanah ? 'Tanah' : 'Bangunan'; ?></td>

                        <!-- File Dokumen (khusus tanah) -->
                        <td><?php echo $is_tanah ? '<a href="../../dokumen/'.$row['file_dokumen'].'">Lihat Dokumen</a>' : '-'; ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        
        <div class="footer">
    <table width="100%">
        <tr>
            <td style="text-align: center;">
                <p style="font-weight:bold;">Menyetujui,</p>
                <p>Kepala Bidang Ketatausahaan</p>
                <br><br>
                <p style="font-weight:bold;">GUSTI ZAINAL ILMI, SE</p>
                <p>NIK. 006 012010</p>
            </td>
            <td style="text-align: center;">
                <p style="font-weight:bold;">DIREKTUR</p>
                <br><br>
                <p style="font-weight:bold;">RUSDIANSYAH, SE</p>
                <p>NIK. 007 032010</p>
            </td>
            <td style="text-align: center;">
                <p>Martapura, <?php echo tgl_indo(date('Y-m-d')); ?></p>
                <p>Pembuat, Plt. Bendahara Barang</p>
                <br><br>
                <p style="font-weight:bold;">RAHMAD HIDAYATTULLAH</p>
                <p>NIK. 044 022011</p>
            </td>
        </tr>
    </table>
</div>

</center>

<?php
function tgl_indo($tanggal)
{
    $bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>
<script>
    window.print();
