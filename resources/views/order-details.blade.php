@extends('layouts.app')

@section('title', 'Order History - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item"><a href="/my-orders">My Orders</a></li>
    <li class="breadcrumb-item active">Order Details</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h2 class="mb-0">Orders Details</h2>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <p class="mb-1 text-muted">Order Number</p>
                            <h5>{{ $order->order_number }}</h5>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1 text-muted">Order Date</p>
                            <h5>{{ $order->created_at->format('d M Y') }}</h5>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1 text-muted">Total</p>
                            <h5>${{ number_format($order->total, 2) }}</h5>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Ordered Items</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            {{ $item->product->name ?? 'Product no longer available' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $item->quantity }}
                                        </td>
                                        <td>
                                            ${{ number_format($item->price, 2) }}
                                        </td>
                                        <td>
                                            ${{ number_format($item->subtotal, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="/my-orders" class="btn btn-outline-secondary">
                            Back to My Orders
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
