<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>CV.Rizky Utama</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('asset/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('asset/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Noto+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Questrial:wght@400&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('asset/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/assets/css/main.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.min.css">

</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div
            class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
                <h1 class="sitename">CV. Rizky Utama</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Home</a></li>
                    <li><a href="#about">Data karyawan</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center content">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <h2>Crafting Digital Experiences with Passion</h2>
                        <p class="lead">Transforming ideas into elegant solutions through creative design and
                            innovative development</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-image">
                            <img src="{{ asset('asset/assets/img/profile/profile-1.webp') }}" alt="Portfolio Hero Image"
                                class="img-fluid" data-aos="zoom-out" data-aos-delay="300">
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section light-background">
            <div class="container">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2 class="card-title text-center mb-3 flex-grow-1">Data Karyawan</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i
                                class="bi bi-plus"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <th>Alamat</th>
                                    <th>Jabatan</th>
                                    <th class="text-center">Action</th>
                                </thead>
                                <tbody>
                                    @forelse ($data as $d)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $d->nama }}</td>
                                            <td>{{ $d->ttl }}</td>
                                            <td>{{ $d->alamat }}</td>
                                            <td>{{ $d->jabatan }}</td>
                                            <td class="d-flex gap-1 justify-content-center align-items-center">
                                                <a href="{{ route('show-data', $d->id) }}"
                                                    class="btn btn-success btn-sm"><i class="bi bi-search"></i></a>
                                                <button class="btn btn-info btn-sm btn-edit" data-bs-toggle="modal"
                                                    data-bs-target="#editModal" data-id="{{ $d->id }}"
                                                    data-nama="{{ $d->nama }}" data-ttl="{{ $d->ttl }}"
                                                    data-alamat="{{ $d->alamat }}"
                                                    data-jabatan="{{ $d->jabatan }}"
                                                    data-awal-kontrak="{{ $d->awal_kontrak }}"
                                                    data-akhir-kontrak="{{ $d->akhir_kontrak }}">
                                                    <i class="bi bi-pen"></i>
                                                </button>
                                                <form class="deleteform" action="{{ route('delete', $d->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i
                                                            class="bi bi-trash"></i></button>
                                                </form>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Button trigger modal -->

            <!-- Modal -->
            <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Pekerja</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('add') }}" method="POST" accept-charset="utf-8"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" class="form-control" name="nama"
                                        placeholder="Nama lengkap" required>
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <textarea name="alamat" cols="5" placeholder="Alamat rumah" class="form-control"></textarea>
                                </div>
                                <div class="row g-2">
                                    <div class="col">
                                        <label for="ttl">Tempat, Tanggal Lahir</label>
                                        <input type="text" class="form-control" name="ttl"
                                            placeholder="Tempat & Tanggal Lahir" required>
                                    </div>
                                    <div class="col">
                                        <label for="jabatan">Jabatan</label>
                                        <input type="text" class="form-control" name="jabatan"
                                            placeholder="Menjabat sebagai" required>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col">
                                        <label for="awal_kontrak">Awal Kontrak</label>
                                        <input type="date" class="form-control" name="awal_kontrak" required>
                                    </div>
                                    <div class="col">
                                        <label for="akhir_kontrak">Akhir Kontrak</label>
                                        <input type="date" class="form-control" name="akhir_kontrak" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col">
                                        <label for="alamat">Scan Spk</label><small class="text-danger"> maximal
                                            20mb</small>
                                        <input type="file" name="scan_spk" class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label for="foto">Foto</label><small class="text-danger"> maximal
                                            5mb</small>
                                        <input type="file" name="foto" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Kembali</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Pekerja</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formEdit" action="" method="POST">
                                @csrf
                                @method('PUT')  
                                <div class="form-group">
                                    <label for="edit_nama">Nama</label>
                                    <input type="text" class="form-control" id="edit_nama" name="nama"
                                        placeholder="Nama lengkap" required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_alamat">Alamat</label>
                                    <textarea id="edit_alamat" name="alamat" cols="5" placeholder="Alamat rumah" class="form-control"></textarea>
                                </div>
                                <div class="row g-2">
                                    <div class="col">
                                        <label for="edit_ttl">Tempat, Tanggal Lahir</label>
                                        <input type="text" class="form-control" id="edit_ttl" name="ttl"
                                            placeholder="Tempat & Tanggal Lahir" required>
                                    </div>
                                    <div class="col">
                                        <label for="edit_jabatan">Jabatan</label>
                                        <input type="text" class="form-control" id="edit_jabatan" name="jabatan"
                                            placeholder="Menjabat sebagai" required>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col">
                                        <label for="edit_awal_kontrak">Awal Kontrak</label>
                                        <input type="date" class="form-control" id="edit_awal_kontrak"
                                            name="awal_kontrak" required>
                                    </div>
                                    <div class="col">
                                        <label for="edit_akhir_kontrak">Akhir Kontrak</label>
                                        <input type="date" class="form-control" id="edit_akhir_kontrak"
                                            name="akhir_kontrak" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col">
                                        <label for="edit_scan_spk">Scan Spk</label><small class="text-danger"> kosongkan 
                                            jika tidak ingin dirubah</small>
                                        <input type="file" name="scan_spk" class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="edit_foto">Foto</label><small class="text-danger"> kosongkan 
                                            jika tidak ingin dirubah</small>
                                        <input type="file" name="foto" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Kembali</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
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

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('asset/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('asset/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('asset/assets/js/main.js') }}"></script>

    <script>
        $(document).ready(function() {
            @if (session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
            @if (session('error'))
                Swal.fire({
                    title: 'Kesalahan!',
                    html: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            @endif

            $(document).on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                const ttl = $(this).data('ttl');
                const alamat = $(this).data('alamat');
                const jabatan = $(this).data('jabatan');
                const awalKontrak = $(this).data('awal-kontrak');
                const akhirKontrak = $(this).data('akhir-kontrak');

                // Set action form
                $('#formEdit').attr('action', '/update/karyawan/' + id);

                // Isi data ke dalam modal
                $('#edit_nama').val(nama);
                $('#edit_ttl').val(ttl);
                $('#edit_alamat').val(alamat);
                $('#edit_jabatan').val(jabatan);
                $('#edit_awal_kontrak').val(awalKontrak);
                $('#edit_akhir_kontrak').val(akhirKontrak);
            });

            $('.deleteform').on('submit', function(event) {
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
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {});
    </script>
</body>

</html>
