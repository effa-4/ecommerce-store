@extends('layouts.app')

@section('title', 'Dashboard - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="mb-0">Dashboard</h2>
                </div>
                <div class="card-body">
                    <h4>Welcome, {{ Auth::user()->name }}</h4>
                    <p class="text-muted">Manage your account and view your order history</p>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="mt-3">My Orders</h5>
                                    <p class="text-muted">View your order history</p>
                                    @php
                                        $orderCount = Auth::user()->orders()->count();
                                    @endphp
                                    <p class="h3">{{ $orderCount }}</p>
                                    <a href="/my-orders" class="btn btn-primary">View Orders</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="mt-3">Shopping Cart</h5>
                                    <p class="text-muted">View items in your cart</p>
                                    @php
                                        $cart = session()->get('cart', []);
                                        $cartCount = array_sum(array_column($cart, 'quantity'))
                                    @endphp
                                    <p class="h3">{{ $cartCount }}</p>
                                    <a href="/cart" class="btn btn-primary">View Cart</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="mt-3">My Profile</h5>
                                    <p class="text-muted">Update account settings</p>
                                    <p class="h4 text-muted">{{ Auth::user()->email }}</p>
                                    <a href="/profile" class="btn btn-primary">Edit Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="/" class="btn btn-outline-secondary">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

