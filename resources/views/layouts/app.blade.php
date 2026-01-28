<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'E-Commerce Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    {{-- <style>

        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
    </style> --}}

    <style>
        /* temporary dark theme */
        body {
            background-color: #1a1a1a !important;
            color: #e0e0e0 !important;
        }

        /* Card styling */
        .card {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #e0e0e0 !important;
        }

        .card-header {
            background-color: #333333 !important;
            border-bottom-color: #404040 !important;
        }

        .card-body {
            background-color: #2d2d2d !important;
        }

        .card-footer {
            background-color: #2d2d2d !important;
            border-top-color: #404040 !important;
        }

        /* Tables */
        .table {
            color: #e0e0e0 !important;
        }

        .table-hover tbody tr:hover {
            background-color: #3a3a3a !important;
        }

        /* Breadcrumb */
        .breadcrumb {
            background-color: #2d2d2d !important;
        }

        .breadcrumb-item a {
            color: #66b3ff !important;
        }

        .breadcrumb-item.active {
            color: #b0b0b0 !important;
        }

        /* Text colors */
        .text-muted {
            color: #b0b0b0 !important;
        }

        .text-dark {
            color: #e0e0e0 !important;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #f0f0f0 !important;
        }

        /* Hover effect for cards */
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(255,255,255,0.1);
        }

        /* Form inputs */
        .form-control, .form-select {
            background-color: #3a3a3a !important;
            border-color: #555555 !important;
            color: #e0e0e0 !important;
        }

        .form-control:focus, .form-select:focus {
            background-color: #404040 !important;
            border-color: #0d6efd !important;
            color: #e0e0e0 !important;
        }

        /* Alerts */
        .alert-info {
            background-color: #1a4d6d !important;
            border-color: #2a5d7d !important;
            color: #c0e0ff !important;
        }

        .alert-warning {
            background-color: #6d5a1a !important;
            border-color: #7d6a2a !important;
            color: #ffe0a0 !important;
        }

        .alert-success {
            background-color: #1a5d2a !important;
            border-color: #2a6d3a !important;
            color: #c0ffc0 !important;
        }
    </style>

</head>
<body>
    {{-- nav bar --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="/" class="navbar-brand">E-Commerce</a>
            <a href="/cart" class="btn btn-outline-light">
                🛒
                @php
                    $cart = session()->get('cart', []);
                    $itemCount = array_sum(array_column($cart, 'quantity'));
                @endphp
                <span class="badge bg-danger">{{ $itemCount }}</span>
            </a>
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
</body>
</html>
