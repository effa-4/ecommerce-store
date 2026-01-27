@extends('layouts.app')

@section('title', 'Categories - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">Categories</li>
@endsection

@section('content')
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
@endsection
