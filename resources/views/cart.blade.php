@extends('layouts.app')

@section('title', 'Shopping Cart - E-Commerce Store')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Shopping Cart</h1>
        {{-- <a href="{{ url ()->previous() != url()->current() ? url()->previous(): '/' }}" class="btn btn-outline-secondary">
            Continue Shopping
        </a> --}}
    </div>

    @if(count($cart)>0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp

                                @foreach ($cart as $id => $item)
                                    @php
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $total += $subtotal;
                                    @endphp

                                    <tr>
                                        <td><strong>{{ $item['name'] }}</strong></td>
                                        <td>${{ number_format($item['price'], 2) }}</td>
                                        <td>{{ $item['quantity'] }}</td>
                                        <td>${{ number_format($subtotal, 2) }}</td>
                                        <td>
                                            <a href="/cart/remove/{{ $id }}" class="btn btn-danger btn-sm">
                                                Remove
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4>Order Summary</h4>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>${{number_format($total, 2) }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex-justify-content-between mb-3">
                            <span class="h5">Total:</span>
                            <strong class="h5 text-primary">${{ number_format($total, 2)}}</strong>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="/checkout" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                            <a href="/" class="btn btn-outline-secondary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            <h4>Your cart is empty</h4>
            <p>Add some products to your cart to see them here.</p>
            <a href="/all-products" class="btn btn-primary">Browse Product</a>
        </div>
    @endif
@endsection
