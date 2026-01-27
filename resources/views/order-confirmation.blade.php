<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Confirmation - E-Commerce Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- header --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="/" class="navbar-brand">E-Commerce</a>
            <a href="/cart" class="btn btn-outline-light">
                🛒 Cart
                @php
                    $cart = session()->get('cart', []);
                    $itemCount = array_sum(array_column($cart, 'quantity'));
                @endphp
                <span class="badge bg-danger">{{ $itemCount }}</span>
            </a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="alert alert-success text-center">
            <h2>Order Placed Successfully!</h2>
            <p class="mb-0">Thank you for your order. We will process it shortly.</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Order Details</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Order Number: </strong> {{ $order->order_number }}</p>
                        <p><strong>Customer Name: </strong> {{ $order->customer_name }}</p>
                        <p><strong>Phone Number: </strong> {{ $order->phone_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Order Date: </strong> {{ $order->created_at }}</p>
                        <p><strong>Shipping Address: </strong> {{ $order->shipping_address }}</p>
                    </div>
                </div>

                <hr>

                <h5>Items Ordered:</h5>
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

                        <tr>
                            <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                            <td><strong>${{ number_format($order->orderItems->sum('subtotal'), 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Shipping Fee:</strong></td>
                            <td><strong>${{ number_format($order->shipping_fee, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Discount:</strong></td>
                            <td><strong>${{ number_format($order->discount_amount, 2) }}</strong></td>
                        </tr>
                        <tr class="table-active">
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4 text-center">
            <a href="/" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
