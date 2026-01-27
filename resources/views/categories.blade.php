<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Categories - E-Commerce Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- header --}}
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

    <div class="container my-5">
        <h1 class="mb-4">Browse by Category</h1>

        @if (count($categories) > 0)
            <div class="row">
                @foreach ($categories as $category)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">{{ $category-> name }}</h3>

                            @if($category->description)
                                <p class="card-text text-muted">{{ $category -> description }}</p>
                            @endif

                            <p class="text-muted mb-3">
                                {{ $category->products_count }}
                                {{ $category->products_count == 1 ? 'product' : 'products' }}
                            </p>

                            <a href="/categories/{{ $category->slug }}" class="btn btn-primary">Browse Products</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
        <div class="alert alert-info">
            No categories available yet.
        </div>
        @endif
    </div>
</body>
</html>
