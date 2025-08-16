<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    <div class="row">
        <div class="col-2">
            @include('admin.index')
        </div>
        <div class="col-10">
            @include('admin.home')
            <div class="container mt-3">
                <h1>Order Details</h1>
                <div class="container mt-5">
                    <h1>Track Order #{{ $order->order_id }}</h1>
                
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                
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
                                            <td>${{ number_format($item->product->price, 2) }}</td>
                                            <td>${{ number_format($item->quantity * $item->product->price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                
                            <!-- Form to update order status -->
                            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label for="status" class="form-label">Update Order Status</label>
                                    <select name="status" class="form-select" id="status" required>
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed
                                        </option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                        </option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Status</button>
                            </form>
                        </div>
                    </div>
                
                    <a href="{{ route('admin.orders') }}" class="btn btn-secondary">Back to Orders</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>

