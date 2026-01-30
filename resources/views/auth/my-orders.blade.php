@extends('layouts.app')

@section('title', 'My Orders - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">My Orders</li>
@endsection

@section('content')
    <h1 class="mb-4">My Orders</h1>

    @if ($orders->coubt() > 0)
        <div class="row">
            @foreach ($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Order #{{ $order->order_number }}</strong>
                                <span class="text-muted ms-2">{{ $order->created_at->format('M d, y h:i A') }}</span>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <p class="mb-1"><strong>Customer:</strong>{{ $order->customer_name }}</p>
                                <p class="mb-1"><strong>Phone:</strong>{{ $order->phone_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Shipping Address:</strong></p>
                                <p class="mb-0 text-muted">{{ $order ->shipping_address }}</p>
                            </div>
                        </div>

                        <h6>Items Ordered:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Products</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->price, 2) }}</td>
                                            <td>${{ number_format($item->subtotal, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td><strong>$ {{ number_format($order->total, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="/order-confirmation/{{ $order->id }}" class="btn btn-sm btn-outline-primary">
                            View full details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            <h4>No orders yet</h4>
            <p>You have not placed any orders yet. Start shopping to see your orders here.</p>
            <a href="/all-products" class="btn btn-primary">Browse Products</a>
        </div>
    @endif

    <div class="mt-4">
        <a href="/dashboard" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>
@endsection
