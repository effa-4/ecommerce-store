<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $product->name }} -E-Commerce Store</title>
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

    {{-- main content --}}
    <div class="container my-5">
        <a href="/" class="btn btn-secondary mb-4">Back to Products</a>

        <div class="row">

            <div class="col-md-6 mb-4">
                <div class="bg-light text-center p-5 rounded">
                    <img src="https://via.placeholder.com/600x400/6c757d/ffffff?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="img-fluid rounded shadow">
                </div>
            </div>

            <div class="col-md-6">
                <h1 class="col-mb-3">{{ $product->name }}</h1>

                @if($product->category)
                    <div class="mb-3">
                        <span class="badge bg-info fs-6">{{ $product->category->name }}</span>
                    </div>
                @endif

                <p class="lead mb-4">{{ $product->description }}</p>

                <div class="mb-4">
                    <h3 class="text-success mb-2">${{ number_format($product->price) }}</h3>
                    <p class="text-muted mb-0">
                        <strong>Available stock:</strong>
                        @if($product->stock > 0)
                            <span class="text-success">{{ $product->stock }} units</span>
                        @else
                            <span class="text-danger">Out of stock</span>
                        @endif
                    </p>
                </div>

                @if($product->stock > 0)
                    <a href="/cart/add/{{ $product->id }}" class="btn btn-success btn-lg">Add to Cart</a>
                @else
                    <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
                @endif



            </div>
        </div>
    </div>
</body>
</html>
