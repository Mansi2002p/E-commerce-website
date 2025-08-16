<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
         .btn-pending {
            background-color: #ffc107; /* Yellow */
            color: black;
        }

        .btn-confirmed {
            background-color: #28a745; /* Green */
            color: white;
        }

        .btn-cancelled {
            /* background-color: #dc3545; Red */
            /* color: white; */
        }
    </style>
</head>

<body>
    <div class="row">
        <div class="col-2">
            @include('admin.index')
        </div>
        <div class="col-10">
            @include('admin.home')
            <div class="container mt-3">
                <h1>All Orders</h1>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Order Status</th>
                            <th>Total Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->order_id }}</td>
                                
                                <td>{{ $order->name }}</td>
                                <td>{{ $order->email }}</td>
                                
                                <td>
                                    <span class="badge 
                                        {{ $order->status == 'pending' ? 'bg-warning' : '' }} 
                                        {{ $order->status == 'confirmed' ? 'bg-success' : '' }} 
                                        {{ $order->status == 'canceled' ? 'bg-danger' : '' }} " >
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.details', ['order' => $order->order_id]) }}" class="btn btn-info btn-sm">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>  
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
