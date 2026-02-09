<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'E-Commerce Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>

        /* light mode */
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .card img {
            transition: transform 0.3s ease;
        }

        .card:hover img {
            transform: scale(1.05);
        }

        /* dark mode */
        body.dark-mode {
            background-color: #1a1a1a;
            color: #e0e0e0;
        }

        body.dark-mode .navbar {
            background-color: #0d0d0d !important;
        }

        body.dark-mode .card {
            background-color: #2d2d2d;
            color: #e0e0e0;
            border-color: #444;
        }

        body.dark-mode .card-header {
            background-color: #1a1a1a !important;
            color: #e0e0e0;
            border-bottom-color: #444;
        }

        body.dark-mode .bg-light {
            background-color: #2d2d2d !important;
        }

        body.dark-mode .text-muted {
            color: #999 !important;
        }

        body.dark-mode .table {
            color: #e0e0e0;
        }

        body.dark-mode .table-hover tbody tr:hover {
            background-color: #333;
        }

        body.dark-mode .breadcrumb {
            background-color: #2d2d2d;
        }

        body.dark-mode .breadcrumb-item a {
            color: #6c9eff;
        }

        body.dark-mode .alert-info {
            background-color: #1a3a52;
            color: #9ec5f7;
            border-color: #2d5a7b;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #2d2d2d;
            color: #e0e0e0;
            border-color: #444;
        }

        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            background-color: #333;
            color: #e0e0e0;
            border-color: #6c9eff;
        }

        /* Dark Mode Toggle Button */
        .dark-mode-toggle {
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.5rem;
            transition: all 0.3s ease;
        }

        .dark-mode-toggle:hover {
            transform: rotate(20deg);
        }
    </style>

</head>
<body>
    {{-- nav bar --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="/" class="navbar-brand">E-Commerce</a>

                <div class="d-flex align-items-center gap-3">
                    {{-- Dark Mode Toggle --}}
                    <button class="btn btn-outline-light dark-mode-toggle"
                            id="darkModeToggle"
                            title="Toggle Dark Mode">
                        <i class="bi bi-moon-fill"></i>
                    </button>

            {{-- Cart Button --}}
            <a href="/cart" class="btn btn-outline-light">
                🛒 Cart
                @php
                    $cart = session()->get('cart', []);
                    $itemCount = array_sum(array_column($cart, 'quantity'));
                @endphp
                <span class="badge bg-danger">{{ $itemCount }}</span>
            </a>

            {{-- Auth Links --}}
            @auth
                {{-- User is logged in --}}
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                        <li><a class="dropdown-item" href="/my-orders">My Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="dropdown-item" style="border:none; background:none; cursor:pointer; width:100%; text-align:left;">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                {{-- User is NOT logged in --}}
                <a href="/login" class="btn btn-outline-light">Login</a>
                <a href="/register" class="btn btn-light">Register</a>
            @endauth
        </div>
    </nav>

    {{-- breadcrumb --}}
    @hasSection('breadcrumb')
        <div class="bg-light py-3">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>
    @endif

    {{-- main content --}}
    <div class="container my-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Dark Mode Toggle Script - ADD THIS --}}
    <script>
        // Check for saved theme preference or default to light mode
        const currentTheme = localStorage.getItem('theme') || 'light';
        const darkModeToggle = document.getElementById('darkModeToggle');
        const toggleIcon = darkModeToggle.querySelector('i');

        // Apply saved theme on page load
        if (currentTheme === 'dark') {
            document.body.classList.add('dark-mode');
            toggleIcon.classList.remove('bi-moon-fill');
            toggleIcon.classList.add('bi-sun-fill');
        }

        // Toggle dark mode on button click
        darkModeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');

            // Update icon
            if (document.body.classList.contains('dark-mode')) {
                toggleIcon.classList.remove('bi-moon-fill');
                toggleIcon.classList.add('bi-sun-fill');
                localStorage.setItem('theme', 'dark');
            } else {
                toggleIcon.classList.remove('bi-sun-fill');
                toggleIcon.classList.add('bi-moon-fill');
                localStorage.setItem('theme', 'light');
            }
        });
    </script>

</body>
</html>
