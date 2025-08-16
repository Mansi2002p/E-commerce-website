<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>



    @include('navbar')
    <div class="container mt-5">
        <h1>Track Your Order {{ $order->order_id }}</h1>

        <div class="card mb-3">
            <div class="card-body">
                <h5>Order Status:
                    @if ($order->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($order->status == 'confirmed')
                        <span class="badge bg-success">Confirmed</span>
                    @elseif($order->status == 'canceled')
                        <span class="badge bg-danger">Cancelled</span>
                    @endif
                </h5>
                <p>Total Amount: ${{ number_format($order->total_amount, 2) }}</p>

                <h6>Products:</h6>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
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
                                <td>{{ number_format($item->product->price, 2) }}</td>
                                <td>{{ number_format($item->quantity * $item->product->price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('order.details') }}" class="btn btn-secondary">Back to Orders</a>
    </div>


</body>

</html>
