<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('navbar')

    <div class="container mt-5">
        <h1>Order Confirmation</h1>
        <p>Thank you for your order! Your order has been successfully placed.</p>

        <h3>Order Details</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4>Total Amount: {{ number_format($order->total_amount, 2) }}</h4>
        <p>We will process your order shortly and notify you of the shipment details.</p>
        

        @if ($order->payment_method === 'cash_on_delivery')
            <p>Since you've selected Cash on Delivery, please be prepared to pay when your order is delivered.</p>
            <a href="{{ route('order.details', ['order' => $order->order_id]) }}" class="btn btn-success">Cash on Delivery</a>
        @else
            <a href="{{ route('payments.create', ['order' => $order->order_id]) }}" class="btn btn-primary">Make Payment</a>
        @endif
    </div>
</body>
</html>

