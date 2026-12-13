<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin PSTI.Log')</title>

    <!-- Font Source Sans 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.css') }}">

    <link rel="stylesheet" href="{{ asset('admin-assets/css/custom-admin.css') }}">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <!-- Navbar -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link fw-semibold">
                            Portal Media Digital Kampus
                        </span>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            {{ Auth::user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link">
                                <i class="bi bi-box-arrow-right"></i>
                                Keluar
                            </button>
                        </form>
                    </li>
                </ul>

            </div>
        </nav>
        <!-- Akhir Navbar -->


        <!-- Sidebar -->
        <aside class="app-sidebar shadow bg-white" data-bs-theme="light">

            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="brand-link">
                    <img src="{{ asset('images/logo-pstilog.png') }}" alt="Logo PSTI.Log"
                        class="brand-image opacity-100 shadow-none"
                        style="width: 35px; height: 35px; object-fit: contain;">
                    <span class="brand-text fw-semibold">PSTI.Log</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" id="navigation">

                        <li class="nav-header">MENU UTAMA</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">PENGELOLAAN KONTEN</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.berita.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-newspaper"></i>
                                <p>Kelola Berita</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.kategori.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-tags"></i>
                                <p>Kategori</p>
                            </a>
                        </li>

                        <li class="nav-header">PENGELOLAAN AKUN</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.pengguna.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Pengguna</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>

        </aside>
        <!-- Akhir Sidebar -->


        <!-- Konten Utama -->
        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <h1 class="mb-0 fs-3">
                        @yield('page-title', 'Dashboard')
                    </h1>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

        </main>
        <!-- Akhir Konten Utama -->


        <!-- Footer -->
        <footer class="app-footer">
            <strong>PSTI.Log</strong>
            <span class="ms-auto">Portal Media Digital Kampus</span>
        </footer>
        <!-- Akhir Footer -->

    </div>


    <!-- JavaScript AdminLTE -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>

    <script src="{{ asset('admin-assets/js/adminlte.js') }}"></script>

</body>


</html>
