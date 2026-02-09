@extends('layouts.app')

@section('title', 'All Products - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">All Products</li>
@endsection

@section('content')
    <h1 class="mb-4">All Products</h1>

    {{-- Search & Filter Section --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="/all-products" method="GET">
                <div class="row g-3">
                    {{-- Search Bar --}}
                    <div class="col-md-4">
                        <label class="form-label">Search Products</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by product name"
                               value="{{ request('search') }}">
                    </div>

                    {{-- Category Filter --}}
                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort Options --}}
                    <div class="col-md-3">
                        <label class="form-label">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="">Default</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                Price: Low to High
                            </option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                Price: High to Low
                            </option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                Name: A to Z
                            </option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                Name: Z to A
                            </option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="w-100">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="/all-products" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Results Info --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">
            @if(request('search') || request('category') || request('sort'))
                {{ $products->count() }} product(s) found
            @else
                Showing all products
            @endif
        </h5>
        <span class="text-muted">{{ $products->count() }} items</span>
    </div>

    {{-- Products Grid --}}
    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card hover-card h-100">
                        {{-- Product Image --}}
                        @if($product->hasMedia('product-images'))
                            <img src="{{ $product->getFirstMediaUrl('product-images') }}"
                                 class="card-img-top"
                                 style="height: 200px; object-fit: cover;"
                                 alt="{{ $product->name }}">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                 style="height: 200px;">
                                <span class="text-muted">No Image</span>
                            </div>
                        @endif

                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>

                            {{-- Category Badge --}}
                            @if($product->category)
                                <span class="badge bg-info mb-2">{{ $product->category->name }}</span>
                            @endif

                            <p class="card-text text-muted">
                                {{ Str::limit($product->description, 80) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="text-primary mb-0">${{ number_format($product->price, 2) }}</h4>

                                {{-- Stock Badge --}}
                                @if($product->stock > 0)
                                    <span class="badge bg-success">In Stock ({{ $product->stock }})</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-footer bg-white">
                            <div class="d-grid gap-2">
                                <a href="/products/{{ $product->id }}" class="btn btn-outline-primary">
                                    View Details
                                </a>
                                @if($product->stock > 0)
                                    <a href="/cart/add/{{ $product->id }}" class="btn btn-primary">
                                        Add to Cart
                                    </a>
                                @else
                                    <button class="btn btn-secondary" disabled>Out of Stock</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            <h5>No products found</h5>
            <p class="mb-0">Try adjusting your search or filters.</p>
        </div>
    @endif
@endsection
