<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('navbar')
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title text-center">Payment Confirmation</h2>
                <p class="text-center text-success"><strong>Thank you! Your payment has been successfully processed.</strong></p>

                <div class="mt-4">
                    <h5>Payment Details:</h5>
                    <ul class="list-group">
                        <li class="list-group-item">
                            <strong>Order ID:</strong> {{ $order->order_id }}
                        </li>
                        <li class="list-group-item">
                            <strong>Customer Name:</strong> {{ $order->name }}
                        </li>
                        <li class="list-group-item">
                            <strong>Transaction ID:</strong> {{ $payment->transition_id }}
                        </li>
                        <li class="list-group-item">
                            <strong>Status:</strong> {{ $payment->status }}
                        </li>
                    </ul>
                </div>

               
                <div class="mt-4 text-center">
                    <a href="{{ route('order.details') }}" class="btn btn-primary">Back to Orders</a>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

