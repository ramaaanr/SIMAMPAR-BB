        <!-- </div> -->
        <!-- /.container-fluid -->

        <!-- </div> -->
        <!-- End of Main Content -->
        <a class="up-icon" data-toggle="modal" data-target="#tipsModal">
            <i class="fa fa-question"></i>
        </a>
        <!-- Footer -->
        <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                    <a href="https://www.instagram.com/ajidhanteee" target="_blank"><span>Copyright &copy; 2024</a></span>
                        <!-- https://www.linkedin.com/in/agung-yoga-setiawan/ -->
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Logout Modal-->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Anda mau Keluar?</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">Pilih "Keluar" di bawah jika Anda siap untuk mengakhiri sesi Anda saat ini.</div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <a class="btn btn-primary" href="../../login/logout.php">Keluar</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal tips -->
        <div class="modal fade" id="tipsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-black" id="exampleModalLabel">Perumda Pasar Bauntung Batuah</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Aplikasi ini dibuat oleh <span class="text-custom">MUHAMMAD FADLI AJIDHANSYAH.</span>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="button" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap core JavaScript-->
        <script src="../../vendor/jquery/jquery.min.js"></script>
        <script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="../../vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="../../js/sb-admin-2.min.js"></script>

        <!-- datetime js -->
        <script type="text/javascript" src="../../js/datetime.js"></script>
        <script type="text/javascript">
            window.onload = date_time('date_time');
        </script>

        <!-- sweet alert js -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

        <!-- DataTables JavaScript -->
        <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>

        <!-- Inisialisasi DataTables -->
        <script>
            $(document).ready(function() {
                $('#tabel').DataTable({
                    "scrollX": true,        // Scroll horizontal untuk tabel yang lebar
                    "scrollY": "400px",     // Scroll vertikal untuk tabel yang panjang
                    "scrollCollapse": true, // Mengaktifkan scroll hanya jika diperlukan
                    "paging": true,         // Paging aktif (membagi halaman)
                    "autoWidth": false,     // Nonaktifkan auto-width agar kolom tidak melampaui lebar
                    "pageLength": 10,       // Jumlah data per halaman
                    "lengthMenu": [10, 25, 50, 100], // Opsi jumlah data per halaman
                    "columnDefs": [
                        { "width": "100px", "targets": 0 },   // Tentukan lebar kolom sesuai kebutuhan
                        { "orderable": false, "targets": -1 } // Nonaktifkan sorting untuk kolom aksi
                    ]
                });
            });
        </script>

        <!-- select2 -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.select2').select2();
            });
        </script>

        <?php if (@$_SESSION['sukses']) { ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'data berhasil dihapus',
                    timer: 3000,
                    showConfirmButton: false
                })
            </script>
            <!-- jangan lupa untuk menambahkan unset agar sweet alert tidak muncul lagi saat di refresh -->
        <?php unset($_SESSION['sukses']);
        } ?>

        <!-- SCRIPT HAPUS DATA SWEET ALERT  -->
        <script>
            $('.alert_hapus').on('click', function() {
                var getLink = $(this).attr('href');
                Swal.fire({
                    title: "Yakin Hapus Data?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Ya',
                    cancelButtonColor: '#3085d6',
                    cancelButtonText: "Batal"

                }).then(result => {
                    //jika klik ya maka arahkan ke proses.php
                    if (result.isConfirmed) {
                        window.location.href = getLink
                    }
                })
                return false;
            });
        </script>

        <?php if (@$_SESSION['sukses']) { ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data Berhasil Dihapus!',
                    timer: 1500, // Notifikasi otomatis hilang setelah 3 detik
                    timerProgressBar: true, // Menampilkan progress bar saat timer berjalan
                    showConfirmButton: false
                })
            </script>
            <!-- jangan lupa untuk menambahkan unset agar sweet alert tidak muncul lagi saat di refresh -->
        <?php unset($_SESSION['sukses']);
        } ?>

        <?php if (@$_SESSION['perbarui']) { ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data Berhasil Diperbarui!',
                    timer: 1500, // Notifikasi otomatis hilang setelah 3 detik
                    timerProgressBar: true, // Menampilkan progress bar saat timer berjalan
                    showConfirmButton: false
                })
            </script>
            <!-- jangan lupa untuk menambahkan unset agar sweet alert tidak muncul lagi saat di refresh -->
        <?php unset($_SESSION['perbarui']);
        } ?>

        <?php if (@$_SESSION['gagal']) { ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Data Gagal Dihapus!',
                    timer: 1500, // Notifikasi otomatis hilang setelah 3 detik
                    timerProgressBar: true, // Menampilkan progress bar saat timer berjalan
                    showConfirmButton: false
                })
            </script>
            <!-- jangan lupa untuk menambahkan unset agar sweet alert tidak muncul lagi saat di refresh -->
        <?php unset($_SESSION['gagal']);
        } ?>



        <!-- SCRIPT SIMPAN/EDIT DATA SWEET ALERT -->
        <script>
            function confirmEdit(form) {
                Swal.fire({
                    title: "Yakin Simpan Perubahan?",
                    text: "Pastikan data yang diedit sudah benar.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Submit form jika pengguna mengonfirmasi simpan data
                    }
                });
                return false; // Mencegah form disubmit langsung
            }
        </script>
        <?php if (@$_SESSION['sukses_edit']) { ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data Berhasil Disimpan!',
                    timer: 3000, // Otomatis hilang setelah 3 detik
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            </script>
        <?php unset($_SESSION['sukses_edit']); ?>
        <?php } ?>

        <script type="text/javascript">
            function alertEdit() {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Data Disimpan.',
                    showConfirmButton: false,
                    timer: 5000
                });
            }
        </script>

        <script>
            function formEdit() {
                document.getElementById("editForm").submit();
            }
        </script>

        <!-- tooltip -->
        <script>
            $(document).ready(function() {
                $('[data-toggle="tooltip"]').tooltip();
            });
        </script>

        <!-- load event -->
        <script>
            // set delay 10s
            var delay = 1000;

            $(window).on('load', function() {
                setTimeout(function() {
                    $("#loading").hide();
                    $(".loader").hide();
                }, delay);
            });
        </script> 