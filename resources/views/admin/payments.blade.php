<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .button {
            width: 40px;
            height: 20px;
            background-color: red;
            border-radius: 10px;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .button::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 16px;
            height: 16px;
            background-color: #fff;
            border-radius: 50%;
            transition: transform 0.3s ease-in-out;
        }

        input {
            display: none;
        }

        input:checked+.button {
            background-color: green;
        }

        input:checked+.button::before {
            transform: translateX(20px);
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
                <h1>Payment Details</h1>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th> Payment Status</th>
                            <th>Transition Id</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->name }}</td>
                                <td>{{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ ucfirst($order->payment_method) }}</td>
                                <td>
                                    @if ($order->payment)
                                        @if ($order->payment->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif ($order->payment->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif ($order->payment->status === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @endif
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $order->payment ? $order->payment->transition_id : 'N/A' }}
                                </td>


                            </tr>
                        @endforeach
                    </tbody>


                </table>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function updateStatus(paymentId, status) {
            if (!confirm(`Are you sure you want to change the status to "${status}"?`)) {
                return;
            }

            fetch(`/admin/update-payment-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ paymentId, status })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Payment status updated successfully!');
                        location.reload();
                    } else {
                        alert('Failed to update payment status.');
                    }
                })
                .catch(error => {
                    console.error('Error updating payment status:', error);
                });
        }
    </script>
</body>

</html>
