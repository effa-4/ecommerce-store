@extends('admin.layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order ' . $order->order_number)

@section('page-actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        Back to Orders
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Number: </strong>{{ $order->order_number }}</p>
                    <p><strong>Order Date: </strong>{{ $order->created_at->format('M d, Y') }}</p>
                    <p><strong>Subtotal: </strong>${{ number_format($order->total, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name: </strong>{{ $order->customer_name }}</p>
                    <p><strong>Email: </strong>{{ $order->email }}</p>
                    <p><strong>Phone: </strong>{{ $order->phone_number }}</p>
                    @if($order->user)
                        <p><strong>Account:</strong> Registered User</p>
                    @else
                        <p><strong>Account:</strong> Guest</p>
                    @endif
                    <p><strong>Shipping Address: </strong>{{ $order->shipping_address }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Order Items</h5>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
