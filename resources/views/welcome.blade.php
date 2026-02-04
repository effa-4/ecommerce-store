@extends('layouts.app')

@section('title', 'Home - E-Commerce Store')

@section('content')
    {{-- shop by category --}}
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
                                <div class="card h-100 hover-card">
                                    {{-- <div class="bg-light d-flex align-items-center justify-content-center" style="height: 120px;">
                                    <span class="text=muted">Image</span>
                                    </div> --}}

                                    <div class="card-body text-center">
                                        <h5 class="card-title text-dark">{{ $category->name }}</h5>
                                        <p class="text-muted mb-0">
                                            {{ $category->products_count }}
                                            {{ $category->products_count == 1 ? 'item' : 'items' }}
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
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">


                            {{-- images --}}
                            @if ($product->hasMedia('product-images'))
                                <img src="{{ $product->getFirstMediaUrl('product-images') }}"
                                    class="card-img-top"
                                    alt="{{ $product->name }}"
                                    style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="text-muted">No image</span>
                                </div>
                            @endif

                            <div class="card-body">
                                @if($product->category)
                                    <span class="badge bg-info text-dark mb-2">{{ $product->category->name }}</span>
                                @endif
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="h4 mb-0 text-primary">${{ number_format($product->price, 2) }}</span>
                                    <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                        @if($product->stock > 0)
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
                                    @if($product->stock > 0)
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
            <div class="alert alert-info">No products available.</div>
        @endif
    </div>
@endsection
