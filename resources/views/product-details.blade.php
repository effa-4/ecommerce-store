{{-- @extends('layouts.app')

@extends('title', $product->name . ' - E-Commerce Store')

@section('content')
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
@endsection --}}


@extends('layouts.app')

@section('title', $product->name . ' - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item"><a href="/all-products">Products</a></li>
    @if($product->category)
        <li class="breadcrumb-item">
            <a href="/categories/{{ $product->category->slug }}">{{ $product->category->name }}</a>
        </li>
    @endif
    <li class="breadcrumb-item active">{{ $product->name }}</li>
@endsection

@section('content')
    <div class="row">
        {{-- Product Image --}}
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                    <span class="text-muted" style="font-size: 4rem;">Image</span>
                </div>
            </div>
        </div>

        {{-- Product Details --}}
        <div class="col-md-6">
            @if($product->category)
                <div class="mb-3">
                    <a href="/categories/{{ $product->category->slug }}" class="badge bg-info text-dark text-decoration-none fs-6">
                        {{ $product->category->name }}
                    </a>
                </div>
            @endif

            <h1 class="mb-3">{{ $product->name }}</h1>
            <div class="mb-3">
                <span class="h2 text-primary">${{ number_format($product->price, 2) }}</span>
            </div>
            <div class="mb-4">
                @if($product->stock > 0)
                    <span class="badge bg-success fs-6">
                        In Stock ({{ $product->stock }} available)
                    </span>
                @else
                    <span class="badge bg-danger fs-6">
                        Out of Stock
                    </span>
                @endif
            </div>

            <div class="mb-4">
                <h5>Description</h5>
                <p class="lead">{{ $product->description }}</p>
            </div>


            <div class="d-grid gap-2 mb-3">
                @if($product->stock > 0)
                    <a href="/cart/add/{{ $product->id }}" class="btn btn-primary btn-lg">
                        Add to Cart
                    </a>
                @else
                    <button class="btn btn-secondary btn-lg" disabled>
                        Out of Stock
                    </button>
                @endif
            </div>

            <div class="d-grid">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>
@endsection
