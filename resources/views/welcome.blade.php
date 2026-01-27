<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-Commerce Store</title>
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

        {{-- categories --}}
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Shop by Category</h2>
                <a href="/categories" class="btn btn-outline-primary">View All Categories</a>
            </div>


            @if(count($categories) > 0)
                <div class="row">
                        @foreach ($categories as $category)
                            <div class="col-md-3 mb-3">
                                <a href="/categories/{{ $category->slug }}" class="text-decoration-none">
                                    <div class="card h-100 text-center hover-card">
                                        <div class="card-body">
                                            <h5 class="card-title text-dark"> {{ $category->name }}</h5>
                                            <p class="text-muted mb-0">
                                                {{ $category->products_count }}
                                                {{ $category->products_count == 1 ? 'item' : 'items'}}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                </div>
            @else
                <div class="alert alert-info">No categories available.</div>
            @endif
        </div>

        {{-- featured products --}}
        <div class="mb-5">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Featured Products</h2>
                <a href="/all-products" class="btn btn-outline-primary">View All Products</a>
            </div>

            @if(count($products) > 0)
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="bg-light text-center p-4">
                                    <img src="https://via.placeholder.com/300x200/6c757d/ffffff?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="img-fluid rounded">
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>

                                    @if($product->category)
                                        <span class="badge bg-info mb-2">{{ $product->category->name }}</span>
                                    @endif

                                    <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                                    <p class="card-text text-success fw-bold">${{ number_format($product->price, 2) }}</p>
                                    <p class="card-text text-muted mb-0">Qty: {{ $product->stock }}</p>

                                    <div class="mt-2">
                                        <a href="/products/{{ $product->id }}" class="btn btn-primary btn-sm">View details</a>
                                        <a href="/cart/add/{{ $product->id }}" class="btn btn-success btn-sm">Add to cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">No products available.</div>
            @endif
        </div>
    </div>
</body>
</html>
