<?php
include '../setting/koneksi.php';
session_start();

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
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
<u><h3>DATA BARANG INVENTARIS (DIATAS 2,5 JUTA)</h3></u>
<br>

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
                    <th>Kondisi Barang</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <!-- <th>Foto</th> -->
                </tr>
            </thead>
            <tbody>
                <?php
                // Mengambil semua data dari tabel barang dan inventaris yang memiliki harga di atas 2,5 juta
                $query_barang = mysqli_query($konek, 
                "SELECT * FROM barang
                INNER JOIN inventaris ON barang.id_inventaris = inventaris.id
                INNER JOIN lokasi ON barang.id_lokasi = lokasi.id
                -- INNER JOIN jabatan 
                WHERE barang.harga_perolehan >= 2500000 AND barang.status_barang = 'Aktif'
                ORDER BY barang.created_at DESC");

                // Variabel untuk menyimpan total harga perolehan
                $total_harga_perolehan = 0;

                $no = 1;
                while ($row = mysqli_fetch_array($query_barang)) {
                    // Menambahkan harga perolehan ke total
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
                        <td><?php echo 'Rp.' . number_format($row['harga_perolehan'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['nama_lokasi']; ?></td>
                        <td><?php echo $row['umur_ekonomis'] . ' Tahun' ; ?></td>
                        <td><?php echo $row['kondisi_barang']; ?></td>
                        <td><?php echo $row['status_barang']; ?></td>
                        <td><?php echo $row['keterangan']; ?></td>
                        <!-- <td>
                            <?php
                            $imagePath = "../img/" . $row['gambar'];
                            // Cek apakah file gambar ada dan kolom gambar tidak kosong
                            if (!empty($row['gambar']) && file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" width="100">';
                            } else {
                                echo '**Gambar tidak ada**';
                            }
                            ?>
                        </td> -->
                    </tr>
                <?php
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" style="text-align:right;font-weight:bold;">Total Harga Perolehan</td>
                    <td style="font-weight:bold;"><?php echo 'Rp.' . number_format($total_harga_perolehan, 0, ',', '.'); ?></td>
                    <td colspan="5"></td>
                </tr>
            </tfoot>
        </table>
        <!--  ======================= -->
          
                
<!--  ======================= -->

        <div class="footer">
    <table width="100%">
        <tr>
        <?php
        // Query untuk mengambil pejabat dengan nama jabatan "Kepala Bidang Ketatausahaan"
            $query_pejabat_ketatausahaan = mysqli_query($konek, 
            "SELECT * FROM jabatan 
            WHERE nama_jabatan = 'Kepala Bidang Ketatausahaan' AND status = 'Aktif'");

            $pejabat_ketatausahaan = mysqli_fetch_array($query_pejabat_ketatausahaan);

        // Query untuk mengambil pejabat dengan nama jabatan "Direktur"
            $query_pejabat_direktur = mysqli_query($konek, 
            "SELECT * FROM jabatan 
            WHERE nama_jabatan = 'Direktur' AND status = 'Aktif'");

            $pejabat_direktur = mysqli_fetch_array($query_pejabat_direktur);

        // Query untuk mengambil pejabat dengan nama jabatan "Bendahara Barang"
            $query_bendahara_barang = mysqli_query($konek, 
            "SELECT * FROM jabatan 
            WHERE nama_jabatan = 'Bendahara Barang' AND status = 'Aktif'");

            $bendahara_barang = mysqli_fetch_array($query_bendahara_barang);
            ?>


                <br>
            <td style="text-align: center;">
                <p style="font-weight:bold;">Menyetujui,</p>
                <p style="font-weight:bold;">
                <?php 
                    if ($pejabat_ketatausahaan) {
                        echo $pejabat_ketatausahaan['nama_jabatan']; 
                    } else {
                        echo "Nama Jabatan tidak ditemukan";
                    }
                    ?>
                </p>

                <br><br>

                <p style="font-weight:bold;">
                    <u><?php 
                    if ($pejabat_ketatausahaan) {
                        echo strtoupper($pejabat_ketatausahaan['nama_pejabat']); 
                    } else {
                        echo "Nama tidak ditemukan";
                    }
                    ?></u>
                </p>

                <p>NIK. 
                    <?php 
                    if ($pejabat_ketatausahaan) {
                        echo $pejabat_ketatausahaan['nik']; 
                    } else {
                        echo "NIK tidak ditemukan";
                    }
                    ?> </p>

            </td>
            <td style="text-align: center;">
                <p style="font-weight:bold;">
                <?php 
                    if ($pejabat_direktur) {
                        echo $pejabat_direktur['nama_jabatan']; 
                    } else {
                        echo "Nama Jabatan tidak ditemukan";
                    }
                    ?>
                </p>
                <br><br>
                <p style="font-weight:bold;">
                    <u><?php 
                    if ($pejabat_direktur) {
                        echo strtoupper($pejabat_direktur['nama_pejabat']); 
                    } else {
                        echo "Nama tidak ditemukan";
                    }
                    ?></u>
                </p>
                <p>NIK. 
                    <?php 
                    if ($pejabat_direktur) {
                        echo $pejabat_direktur['nik']; 
                    } else {
                        echo "NIK tidak ditemukan";
                    }
                    ?></p>

            </td>
            <td style="text-align: center;">
                <p style="font-weight:bold;">
                    Martapura, <?php echo tgl_indo(date('Y-m-d')); ?></p>
                    <br>
                <p style="font-weight:bold;">Pembuat,</p>
                <p style="font-weight:bold;">
                <?php 
                    if ($bendahara_barang) {
                        echo $bendahara_barang['nama_jabatan']; 
                    } else {
                        echo "Nama Jabatan tidak ditemukan";
                    }
                    ?></p>
                <br><br>
                <p style="font-weight:bold;">
                <u><?php 
                    if ($bendahara_barang) {
                        echo strtoupper($bendahara_barang['nama_pejabat']); 
                    } else {
                        echo "Nama tidak ditemukan";
                    }
                    ?></u>
                </p>
                <p>NIK. 
                    <?php 
                    if ($bendahara_barang) {
                        echo $bendahara_barang['nik']; 
                    } else {
                        echo "tidak ditemukan";
                    }
                    ?></p>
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
</script>
