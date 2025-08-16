<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('navbar')
    <div class="container mt-5">
        <h1>Checkout</h1>

       
        @if (count($cart) == 0)
            <p>Your cart is empty. <a href="{{ route('home') }}">Shop now</a>.</p>
        @else
            <h3>Order Summary</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td><img src="{{ asset('storage/' . $item->product->image) }}" width="200px" height="100px" alt="{{ $item->product->name }}"></td>
                            <td>{{ number_format($item->product->price, 2) }}</td>
                            <td>{{ number_format($item->quantity * $item->product->price, 2) }}</td>
                           
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                <h4>Total Amount: <strong>{{ number_format($cart->sum(fn($item) => $item->quantity * $item->product->price), 2) }}</strong></h4>
            </div>
            <h3 class="mt-5">Billing Information</h3>
            <form method="POST" action="{{ route('checkout.process') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Shipping Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="payment" class="form-label">Payment Method</label>
                    <select class="form-select" id="payment" name="payment_method" required>
                        <option value="credit_card">Credit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="cash_on_delivery">Cash on Delivery</option>
                    </select>
                </div>
                <form method="POST" action="{{ route('paypal.create') }}">
                    @csrf
                    <input type="hidden" name="amount" value="100.00"> <!-- Replace with your dynamic total amount -->
                    <button type="submit">Pay with PayPal</button>
                </form>
                
                <button type="submit" class="btn btn-primary mt-3">Place Order</button>
            </form>
        @endif
    </div>
</body>
</html>

