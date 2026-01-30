@extends('layouts.app')

@section('title', 'Category Products - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item"><a href="/categories">Categories</a></li>
    <li class="breadcrumb-item active"> {{ $category -> name }}</li>
@endsection

@section('content')
{{-- page header --}}
    <div class="mb-4">
        <h1>{{ $category->name }}</h1>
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

                        {{-- product image placeholder --}}
                        @if ($product->hasMedia('product-images'))
                            <img src="{{ $product->getFirstMediaUrl('product-images') }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                                style="height: 150px; object-fit:cover;">
                        @else
                            <div class="bg-light d-flec align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">No Image</span>
                            </div>
                        @endif

                        <div class="card-body">

                            {{-- category badge --}}
                            <span class="badge bg-info text-dark mb-2">{{ $product->category->name }}</span>
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>

                            <div class="d-flex justify-content-between align-items-center mb-3">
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
                                    <a href="/cart/add/{{ $product->id }}" class="btn btn-primary btn-sm">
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
            <h4>No products found</h4>
            <p>There are no products in the "{{ $category->name }}" category yet</p>
            <a href="/categories" class="btn btn-primary">Browse other categories</a>
        </div>
    @endif

    {{-- back button --}}
    <div class="mt-4">
        <a href="/categories" class="btn btn-outline-secondary">Back to All Categories</a>
    </div>
@endsection
