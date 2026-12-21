<?php
include '../setting/koneksi.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
}
?>

<style>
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
        left: 20px;
        top: 8px;
        width: 130px;
        height: auto;
    }

    .kop-surat .logo-kanan {
        position: absolute;
        right: 20px;
        top: 10px;
        width: 90px;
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

    .demo {
        border: 1px solid;
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
    }

    .demo th, .demo td {
        border: 1px solid;
        padding: 8px;
        text-align: left;
    }
</style>

<center>
    <div class="kop-surat">
        <img src="../img/logo-perumda.png" alt="Logo Perusahaan" class="logo-kiri">
        <div class="judul">
            <h2>PERUSAHAAN UMUM DAERAH (PERUMDA)<br>PASAR BAUNTUNG BATUAH</h2>
            <p><i>Kabupaten Banjar, Kalimantan Selatan</i><br>
            <i>Jl. Ahmad Yani No. 1, Martapura, Kalimantan Selatan</i><br>
            <i>0812-3456-7890</i></p>
        </div>
        <img src="../img/logo-kab-banjar.png" alt="Logo Kabupaten" class="logo-kanan">
    </div>
    <div class="line"></div>

    <h3><u>RIWAYAT AKTIVITAS SISTEM</u></h3>
    <br>

    <table class="demo">
        <thead>
            <tr>
                <th style="width: 20%;">Waktu</th>
                <th style="width: 20%;">Pengguna</th>
                <th style="width: 15%;">Level</th>
                <th style="width: 45%;">Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($konek, "SELECT * FROM aktivitas ORDER BY waktu DESC");

            while ($row = mysqli_fetch_assoc($query)) {
                $waktu = date("d-m-Y H:i:s", strtotime($row['waktu']));
                $nama = htmlspecialchars($row['nama']);
                $level = htmlspecialchars($row['level']);
                $aktivitas = htmlspecialchars($row['aktivitas']);

                echo "<tr>
                    <td>$waktu</td>
                    <td>$nama</td>
                    <td>$level</td>
                    <td>$aktivitas</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

    <br><br>

    <div style="text-align:right; width:100%;">
        <p>Martapura, <?php echo tgl_indo(date('Y-m-d')); ?></p>
        <p><strong>Petugas/Pengguna Sistem</strong></p>
        <br><br><br>
        <p><u><?php echo strtoupper($_SESSION['nama'] ?? ''); ?></u></p>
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
