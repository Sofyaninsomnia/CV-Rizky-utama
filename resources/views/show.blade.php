<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>CV.Rizky Utama</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <link href="{{ asset('asset/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('asset/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Noto+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Questrial:wght@400&display=swap"
        rel="stylesheet">

    <link href="{{ asset('asset/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <link href="{{ asset('asset/assets/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div
            class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
                <h1 class="sitename">CV Rizky utama</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ route('index') }}" class="active">Home</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>

    <main class="main">
        <section id="about" class="about section light-background">
            <div class="container">
                <div class="row">

                    <div class="col-xl-4">
                        <div class="d-flex flex-column justify-content-center align-items-center">
                            <div class="card">
                                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Profil"
                                        class="rounded-circle" style="width: 180px; height: 180px; object-fit: cover;">
                                    <h4 class="text-center">{{ $data->nama }}</h4>
                                    <h5>NO ID: {{ sprintf('%06d', $data->id) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8">
                        <div class="card">
                            <div class="card-body pt-3">
                                <ul class="nav nav-tabs nav-tabs-bordered">
                                    <li class="nav-item">
                                        <button class="nav-link active" data-bs-toggle="tab"
                                            data-bs-target="#profile-overview">Overview</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab"
                                            data-bs-target="#profile-data">Dokumen</button>
                                    </li>
                                </ul>

                                <div class="tab-content pt-2">
                                    <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                        <h5 class="card-title">Detail Karyawan</h5>
                                        <div class="row">
                                            <div class="col-lg-3 col-md-4 label">Nama Lengkap</div>
                                            <div class="col-lg-9 col-md-8 mb-1">: {{ $data->nama }}</div>
                                            <div class="col-lg-3 col-md-4 label">Tempat tgl lahir</div>
                                            <div class="col-lg-9 col-md-8 mb-1">: {{ $data->ttl }}</div>
                                            <div class="col-lg-3 col-md-4 label">Alamat Rumah</div>
                                            <div class="col-lg-9 col-md-8 mb-1">: {{ $data->alamat }}</div>
                                            <div class="col-lg-3 col-md-4 label">Jabatan</div>
                                            <div class="col-lg-9 col-md-8 mb-1">: {{ $data->jabatan }}</div>
                                            <div class="col-lg-3 col-md-4 label">Awal Kontrak</div>
                                            <div class="col-lg-9 col-md-8 mb-1">: {{ $data->awal_kontrak }}</div>
                                            <div class="col-lg-3 col-md-4 label">Akhir Kontrak</div>
                                            <div class="col-lg-9 col-md-8 mb-1">: {{ $data->akhir_kontrak }}</div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade profile-data pt-3" id="profile-data">
                                        <h5 class="card-title text-center">Dokumen</h5>
                                        <div class="mt-4 text-center"><a href="{{ Storage::url($data->scan_spk) }}"
                                                target="_blank">View document</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('report', $data->id) }}" class="btn btn-success mt-2">Report</a>
                    </div>


                </div>
            </div>
        </section>
    </main>

    <footer id="footer" class="footer">
        <div class="container">
            <div class="copyright text-center ">
                <p>© <span>Copyright</span> <strong class="px-1 sitename">Symphony</strong> <span>All Rights
                        Reserved</span></p>
            </div>
        </div>
    </footer>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <script src="{{ asset('asset/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest"></script>
    <script src="{{ asset('asset/assets/js/main.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Perbaiki selector, 'btn-edit' harus diawali titik (.) karena itu class
            $(document).on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                const awalKontrak = $(this).data('awal-kontrak');
                const akhirKontrak = $(this).data('akhir-kontrak');
                const scanSpk = $(this).data('scan-spk');
                const foto = $(this).data('foto');

                $('#formEdit').attr('action', `/update-route/${id}`); // Ganti dengan route yang sesuai

                $('#edit_id').val(id);
                $('#edit_awal_kontrak').val(awalKontrak);
                $('#edit_akhir_kontak').val(akhirKontrak);
                $('#edit_scan_spk').val(scanSpk);
                $('#edit_foto').val(foto);

                $('#editModal').modal('show');
            });

            const deleteForms = document.querySelectorAll('.deleteform');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    Swal.fire({
                        title: "Apakah Kamu Yakin?",
                        text: "Data yang sudah dihapus tidak dapat dikembalikan!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Ya, Hapus!",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Perbaiki 'DomContentLoaded' menjadi 'DOMContentLoaded'
            new simpleDatatables.DataTable("#myDataTable");
        });
    </script>
</body>

</html>
