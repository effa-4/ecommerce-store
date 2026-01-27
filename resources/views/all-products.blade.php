<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Products - E-Commerce Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- nav header --}}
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
            {{-- </a> --}}
        </div>
    </nav>

    {{-- main content --}}
    <div class="container my-5">
        <div class="mb-4">
            <a href="/" class="btn btn-secondary btn-sm">Back to Home</a>
        </div>

        <h1 class="mb-4">All Products</h1>

        <p class="text-muted mb-4">
            Showing {{ count($products) }}
            {{ count($products) == 1 ? 'product' : 'products' }}
        </p>

        @if(count($products) > 0)
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>

                                @if($product->category)
                                    <span class="badge bg-info mb-2">{{ $product->category->name }}</span>
                                @endif

                                <p class="card-text">{{ Str::limit($product->description) }}</p>
                                <p class="card-text text-success fw-bold">${{ number_format($product->price, 2) }}</p>
                                <p class="card-text text-muted mb-0">Qty: {{ $product->stock }}</p>

                                <div class="mt-2">
                                    <a href="/products/{{ $product->id }}" class="btn btn-primary btn-sm">View Details</a>
                                    <a href="/cart/add/{{ $product->id }}" class="btn btn-success btn-sm">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">No products available yet.</div>
        @endif
    </div>

</body>
</html>
