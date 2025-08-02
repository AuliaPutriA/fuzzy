<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '🌶️ Sistem Evaluasi Tanaman Cabai') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- 🌿 Custom Style -->
    <style>
        body {
            background-image: url('https://png.pngtree.com/element_our/20190524/ourmid/pngtree-green-cartoon-chili-material-image_1096394.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Nunito', sans-serif;
            color: #000;
        }

        .header-green {
            background-color: #66bb6a; /* Hijau segar */
            color: #fff;
            padding: 20px;
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 100, 0, 0.3);
        }

        .navbar {
            background-color: #81c784 !important; /* Hijau navbar */
        }

        .navbar-brand,
        .nav-link,
        .dropdown-item {
            color: #fff !important;
            font-weight: bold;
        }

        .navbar-brand:hover,
        .nav-link:hover,
        .dropdown-item:hover {
            color: #e8f5e9 !important;
        }

        main {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 30px;
            margin: 30px auto;
            max-width: 1000px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: #a5d6a7;
            text-align: center;
            padding: 15px;
            color: #2e7d32;
            font-size: 0.9rem;
            margin-top: 40px;
        }
    </style>
</head>

<body>
    <div id="app">
        <!-- ✅ Header Hijau Atas -->
        <div class="header-green">
            🌿 Sistem Evaluasi Kesehatan Tanaman Cabai
        </div>

        <!-- ✅ Navbar Menu -->
        <nav class="navbar navbar-expand-md navbar-light shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                    Admin Panel
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('symptoms.index') }}">🌱 Gejala</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rules.index') }}">📋 Aturan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('consultation') }}" target="_blank">🩺 Konsultasi</a>
                        </li>
                    </ul>

                    <!-- Right Side -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <!-- ✅ Konten Utama -->
        <main class="py-4">
            @yield('content')
        </main>

        <!-- ✅ Footer -->
        <footer>
            &copy; {{ date('Y') }} AULIA PUTRI, KISKA AYU, UMI ILYA | Sistem Evaluasi Tanaman Cabai
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>
