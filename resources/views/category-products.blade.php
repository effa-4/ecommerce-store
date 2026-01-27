<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $category->name }} - E-Commerce Store</title>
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
            </a>
        </div>
    </nav>

    {{-- breadcrumb navigation --}}
    <div class="bg-light py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="/categories">Categories</a></li>
                    <li class="breadcrumb-item active">{{ $category -> name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- category header --}}
    <div class="container my-5">
        <div class="mb-4">
            <h1>{{ $category->description }}</h1>
            @if($category->description)
                <p class="text-muted">{{ $category->description }}</p>
            @endif
            <p class="text-muted">
                {{ count($products) }}
                {{ count($products) == 1 ? 'product':'products' }} available
            </p>
        </div>

         @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

            {{-- products grid --}}
        @if (count($products) > 0)
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">Image</span>
                            </div>

                            <div class="card-body">
                                <span class="badge bg-info text-dark mb-2">{{ $product->category->name }}</span>
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>

                                <div class="D-flex justify-content-between align-items-center mb-3">
                                    <span class="h4 mb-0 text-primary">${{ number_format($product->price, 2) }}</span>
                                    <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                        @if ($product->stock > 0)
                                            In Stock ({{ $product->stock }})
                                        @else
                                            Out of Stock
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="card-footer bg-white">
                                <div class="d-grid gap-2">
                                    <a href="/products/{{ $product->id }}" class="btn btn-outline-primary btn-sm">
                                        View Details
                                    </a>
                                    @if($product->stock >0)
                                        <a href="/cart/add/{{ $product->id }}" class="btn btn-priamary btn-sm">
                                            Add to Cart
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            Out of Stock
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning">
                <h4>No profucts found</h4>
                <p>There are no products in the "{{ $category->name }}" category yet</p>
                <a href="/categories" class="btn btn-primary">Browse other categories</a>
            </div>
        @endif

        {{-- back button --}}
        <div class="mt-4">
            <a href="/categories" class="btn btn-outline-secondary">Back to All Categories</a>
        </div>
    </div>

</body>
</html>
