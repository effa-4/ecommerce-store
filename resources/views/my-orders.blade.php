@extends('layouts.app')

@section('title', 'Order History - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">My Orders</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h2 class="mb-0">My Orders</h2>
                </div>

                <div class="card-body">
                    <p class="text-muted mb-4">
                        View your order history
                    </p>

                    @if($orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->created_at->format('d M Y') }}</td>
                                            <td>${{ number_format($order->total, 2) }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            You have not placed any orders yet.
                        </div>
                    @endif

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="/dashboard" class="btn btn-outline-secondary">
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection




{{-- @extends('layouts.app')

@section('title', 'My Orders - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">My Orders</li>
@endsection

@section('content')
    <h1 class="mb-4">My Orders</h1>

    @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-light">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Order #{{ $order->order_number }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Date:</small>
                                    {{ $order->created_at->format('M d, Y') }}
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Total:</small>
                                    <strong class="text-primary">${{ number_format($order->total, 2) }}</strong>
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="/mr-orders/{{ $order->id }}" class="btn btn-sm btn-primary">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-3">Order Items:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Quantity</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($order->orderItems as $item)
                                                    <tr>
                                                        <td>{{ $item->product->name }}</td>
                                                        <td>${{ number_format($item->price, 2) }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>${{ number_format($item->subtotal, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <h6>Shipping Address:</h6>
                                    <p class="mb-0">{{ $order->customer_name }}</p>
                                    <p class="mb-0">{{ $order->phone_number }}</p>
                                    <p class="mb-0">{{ $order->shipping_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        {{-- <div class="mt-3">
            {{ $orders->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <h4>No Orders Yet</h4>
            <p>You haven't placed any orders yet.</p>
            <a href="/all-products" class="btn btn-primary">Start Shopping</a>
        </div>
    @endif
@endsection --}}
