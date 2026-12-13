<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PSTI.Log')</title>

    <link rel="stylesheet" href="{{ asset('user-assets/css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">

            <!-- Logo dan Identitas -->
            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ asset('images/logo-pstilog.png') }}" alt="Logo PSTI.Log">

                <div>
                    <h2>PSTI.Log</h2>
                    <small>Portal Media Digital Kampus</small>
                </div>
            </a>

            <!-- Menu Navigasi -->
            <div class="navbar-menu">
                <a href="{{ route('home') }}" class="active">
                    Beranda
                </a>
            </div>

        </div>
    </nav>

    <!-- Konten Halaman -->
    @yield('content')

    <!-- JavaScript -->
    <script src="{{ asset('user-assets/js/script.js') }}"></script>

    <script>
        const profileMenuButton = document.querySelector('#profile-menu-button');
        const profileSubmenu = document.querySelector('#profile-submenu');

        if (profileMenuButton && profileSubmenu) {
            profileMenuButton.addEventListener('click', function() {
                profileSubmenu.classList.toggle('show');
            });
        }
    </script>

</body>

</html>
