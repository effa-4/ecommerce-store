@extends('layouts.app')

@section('title', 'Checkout - E-Commerce Store')

@section('content')
    <h1 class="mb-4">Checkout</h1>

    <div class="row">

        <div class="col-lg-5 order-lg-2 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Order Summary</h4>
                </div>
                <div class="card-body">
                    @php $subtotal = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $subtotal += $item['price'] * $item['quantity']; @endphp
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item['name'] }} <small class="text-muted">x{{ $item['quantity'] }}</small></span>
                            <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>${{ number_format($subtotal, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping Fee:</span>
                        <span id="shippingFeeDisplay">$5.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount:</span>
                        <span id="discountDisplay">$0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-primary" id="totalDisplay">${{ number_format($subtotal + 5, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shipping Form Column --}}
        <div class="col-lg-7 order-lg-1">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Shipping Information</h4>
                </div>
                <div class="card-body">
                    <form action="/checkout" method="POST">
                        @csrf

                <div class="card-body">
                    <form action="/checkout" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name<span class="text-danger">*</span></label>
                            <input type="text"
                                name="customer_name"
                                class="form-control"
                                value="{{ Auth::check() ? Auth::user()->name : old('customer_name') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address<span class="text-danger">*</span></label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                                {{ Auth::check() ? 'readonly' : '' }}
                                required>
                            @if(Auth::check())
                                <small class="text-muted">Using your account email</small>
                            @else
                                <small class="text-muted">Order confirmation will be sent to this email</small>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number<span class="text-danger">*</span></label>
                            <input type="tel"
                                name="phone_number"
                                class="form-control"
                                value="{{ old('phone_number') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shipping Address<span class="text-danger">*</span></label>
                            <textarea name="shipping_address"
                                    class="form-control"
                                    rows="3"
                                    required>{{ old('shipping_address') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shipping Fee</label>
                            <input type="number" name="shipping_fee" class="form-control" value="5.00" step="0.01" readonly>
                            <small class="text-muted">Standard shipping fee applied</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Discount Code (optional)</label>
                            <input type="number" name="discount_amount" class="form-control" value="0.00" step="0.01">
                            <small class="text-muted">Enter discount amount if you have a code</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                Place Order
                            </button>
                            <a href="/cart" class="btn btn-outline-secondary">
                                Back to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
