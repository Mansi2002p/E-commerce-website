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
        <h1>All Orders</h1>
        <table class="table table-bordered">
            <thead>
                
            </thead>
            <tbody>
                @foreach ($orders as $order)
                
                @endforeach
            </tbody>
        </table>

        <h6 class="mt-6">Products Details:</h6>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>

                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->product->price, 2) }}</td>
                        <td>{{ number_format($item->quantity * $item->product->price, 2) }}</td>
                        
                        <td>
                            <!-- View Details button -->
                            <a href="{{ route('order.track', $order->order_id) }}" class="btn btn-info">Track Order</a>

                        </td>
                    </tr>
                   
                @endforeach 
                <tr scope="row">
                    <td colspan="5" class="text-center"> <strong>Total Amount:{{ number_format($order->total_amount, 2) }}</strong></td>
                </tr>

            </tbody>
        </table>
    </div>
</body>

</html>




