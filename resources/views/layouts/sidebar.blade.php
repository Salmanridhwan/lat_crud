<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    @yield('styles')

    <style>
        /* Font Dasar Vintage */
        body {
            font-family: 'Merriweather', serif;
            background-color: #f7f3e8;
            /* Warna kertas/parchment */
            color: #4a3c30;
            /* Warna teks coklat tua */
        }

        /* Judul Halaman (H1, H2, dll) */
        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Playfair Display', serif;
            color: #3e3228;
            /* Warna judul sedikit lebih gelap */
        }

        /* Navbar */
        .navbar.bg-dark {
            background-color: #5a463a !important;
            /* Ganti .bg-dark jadi coklat vintage */
            border-bottom: 3px solid #3e3228;
        }

        /* Tabel */
        .table {
            border-color: #bfae9c;
            /* Border tabel coklat soft */
        }

        /* Header Tabel */
        .table>thead>tr>th {
            background-color: #dcd0b8;
            /* Latar header beige */
            color: #4a3c30;
            border-bottom-width: 2px;
            border-color: #bfae9c;
        }

        /* Body Tabel */
        .table td,
        .table th {
            border-color: #dcd0b8;
        }

        /* Ganti warna striping */
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: #f7f3e8;
            /* Krem muda (sama dgn body) */
            color: #4a3c30;
        }

        .table-striped>tbody>tr:nth-of-type(even)>* {
            background-color: #ede6d5;
            /* Krem lebih gelap untuk striping */
            color: #4a3c30;
        }

        /* Tombol-tombol */
        .btn-dark {
            background-color: #5a463a;
            border-color: #4a3c30;
            color: #f7f3e8;
        }

        .btn-dark:hover {
            background-color: #4a3c30;
            border-color: #3e3228;
        }

        /* Tombol Edit Vintage (btn-warning) */
        .btn-warning {
            background-color: #d8c7a9;
            border-color: #c9bcae;
            color: #4a3c30;
        }

        .btn-warning:hover {
            background-color: #c9bcae;
            color: #4a3c30;
        }

        /* Tombol Hapus Vintage (btn-danger) */
        .btn-danger {
            background-color: #a46a6a;
            /* Warna merah pudar */
            border-color: #945a5a;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #945a5a;
        }

        .sidebar {
            background-color: #efe6d8;
            min-height: 80vh;
            border-right: 1px solid #d3c8b2;
        }

        .sidebar .nav-link {
            color: #4a3c30;
        }

        .sidebar .nav-link.active {
            background-color: #d7c9ad;
            color: #3e3228;
            font-weight: 600;
        }

        .content-area {
            padding-top: 20px;
            padding-bottom: 40px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <h1>SI AKADEMIK</h1>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <aside class="col-md-3 sidebar p-3">
                <nav class="nav flex-column">
                    @if(auth()->check() && auth()->user()->role === 'mahasiswa')
                        {{-- Menu untuk Mahasiswa: hanya Mahasiswa dan Nilai --}}
                        <a class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" href="/mahasiswa">Mahasiswa</a>
                        <a class="nav-link {{ request()->is('nilai*') ? 'active' : '' }}" href="/nilai">Nilai</a>
                    @elseif(auth()->check() && auth()->user()->role === 'dosen')
                        {{-- Menu untuk Dosen: Mahasiswa, Mata Kuliah, dan Nilai --}}
                        <a class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" href="/mahasiswa">Mahasiswa</a>
                        <a class="nav-link {{ request()->is('matakuliah*') ? 'active' : '' }}" href="/matakuliah">Mata
                            Kuliah</a>
                        <a class="nav-link {{ request()->is('nilai*') ? 'active' : '' }}" href="/nilai">Nilai</a>
                    @else
                        {{-- Menu untuk Admin: semua menu --}}
                        <a class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" href="/mahasiswa">Mahasiswa</a>
                        <a class="nav-link {{ request()->is('prodi*') ? 'active' : '' }}" href="/prodi">Prodi</a>
                        <a class="nav-link {{ request()->is('dosen*') ? 'active' : '' }}" href="/dosen">Dosen</a>
                        <a class="nav-link {{ request()->is('matakuliah*') ? 'active' : '' }}" href="/matakuliah">Mata
                            Kuliah</a>
                        <a class="nav-link {{ request()->is('nilai') ? 'active' : '' }}" href="/nilai">Nilai</a>
                        <a class="nav-link {{ request()->is('nilai-api*') ? 'active' : '' }}" href="/nilai-api">Nilai (API)</a>
                    @endif
                </nav>

                <hr>
                <nav class="nav flex-column">
                    <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                </nav>
            </aside>

            <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display:none;">
                @csrf
            </form>

            <main class="col-md-9 content-area">
                <div class="container">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    @yield('scripts')
</body>

</html>