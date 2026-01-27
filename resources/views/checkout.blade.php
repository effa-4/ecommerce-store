<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout - E-Commerce Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- header --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="/" class="navbar-brand">E-Commerce</a>
            <a href="/cart" class="btn btn-outline-light">
                🛒
                @php
                    $cart = session()->get('cart', []);
                    $itemCount = array_sum(array_column($cart, 'quantity'));
                @endphp
                <span class="badge bg-danger">{{ $itemCount }}</span>
            </a>
        </div>
    </nav>

    {{-- main content --}}
    <div class="container my-5">
        <h1 class="mb-4">Checkout</h1>

        <div class="row">

            <div class="col-md-6">
                <h3>Order Summary</h3>
                <table class="table">
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($cart as $id => $item)
                            @php
                                $subtotal = $item["price"] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $item['name'] }} (x{{ $item['quantity'] }})</td>
                                <td class="text-end">${{ number_format($subtotal, 2) }}</td>
                            </tr>
                        @endforeach

                        <tr class="table-active">
                            <td><strong>Total:</strong></td>
                            <td class="text-end"><strong>${{ number_format($total, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>


            <div class="col-md-6">
                <h3>Shipping Information</h3>
                <form action="/checkout" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shipping Fee</label>
                        <input type="number" name="shipping_fee" class="form-control" value="5.00" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Discount Amount</label>
                        <input type="number" name="discount_amount" class="form-control" value="0.00" step="0.01">
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">Place Order</button>

                </form>
            </div>
        </div>

        <div class="mt-3">
            <a href="/cart" class="btn btn-secondary">Back to Cart</a>
        </div>
    </div>
</body>
</html>
