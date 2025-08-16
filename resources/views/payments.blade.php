<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('navbar')
    <div class="container mt-5">
        <h1>Make Payment</h1>
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->order_id }}">
            @if(isset($cart) && $cart->isNotEmpty())
    @foreach($cart as $item)
        <input type="hidden" name="cust_id" value="{{ $item->cust_id }}">
    @endforeach
@else
    <p>No cart items found.</p>
@endif

            <div class="mb-3">
                <label for="name" class="form-label">Customer Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $order->name }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount"
                    value="{{ $order->total_amount }}" readonly>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select class="form-control" id="payment_method" name="payment_method" required>
                    <option value="credit_card">Credit Card</option>
                    <option value="paypal">PayPal</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="transaction_id" class="form-label">Transaction ID</label>
                <input type="text" class="form-control" id="transaction_id" name="transaction_id" required>
            </div>
          
            <button type="submit" class="btn btn-primary">Submit Payment</button>
        </form>
    </div>
</body>

</html>
