@extends('layouts.app')

@section('title', 'Order Confirmation - E-Commerce Store')

@section('content')
    {{-- Success Banner --}}
    <div class="text-center mb-5">
        <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
        </div>
        <h1 class="mb-2">Order Placed Successfully!</h1>
        <p class="lead text-muted">Thank you for your order. We will process it shortly.</p>
    </div>

    {{-- Order Details Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Order Details</h4>
                </div>
                <div class="card-body">
                    {{-- Customer Info --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary">Customer Information</h5>
                            <p class="mb-1"><strong>Order Number:</strong> {{ $order->order_number }}</p>
                            <p class="mb-1"><strong>Customer Name:</strong> {{ $order->customer_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                            <p class="mb-1"><strong>Phone Number:</strong> {{ $order->phone_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">Order Information</h5>
                            <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                            <p class="mb-1"><strong>Order Time:</strong> {{ $order->created_at->format('h:i A') }}</p>
                            <p class="mb-1"><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
                        </div>
                    </div>

                    <hr>

                    {{-- Order Items --}}
                    <h5 class="text-primary mb-3">Items Ordered</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product->name }}</strong>
                                            @if($item->product->category)
                                                <br><small class="text-muted">{{ $item->product->category->name }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">${{ number_format($item->price, 2) }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">${{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                    <td class="text-end"><strong>${{ number_format($order->orderItems->sum('subtotal'), 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Shipping Fee:</strong></td>
                                    <td class="text-end"><strong>${{ number_format($order->shipping_fee, 2) }}</strong></td>
                                </tr>
                                @if($order->discount_amount > 0)
                                    <tr>
                                        <td colspan="3" class="text-end text-success"><strong>Discount:</strong></td>
                                        <td class="text-end text-success"><strong>-${{ number_format($order->discount_amount, 2) }}</strong></td>
                                    </tr>
                                @endif
                                <tr class="table-primary">
                                    <td colspan="3" class="text-end"><strong class="fs-5">Total:</strong></td>
                                    <td class="text-end"><strong class="fs-5 text-primary">${{ number_format($order->total, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="text-center mt-4">
                <a href="/" class="btn btn-primary btn-lg">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
@endsection
