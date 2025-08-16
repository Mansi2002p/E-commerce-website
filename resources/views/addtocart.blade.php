<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('navbar')
    <div class="container mt-5">
        <h1>Your Cart</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($cart->isEmpty())
            <p>Your cart is empty. <a href="{{ route('home') }}">Shop now</a>.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $item)
                        <tr>
                            <td><img src="{{ asset('storage/' . $item->product->image) }}" width="200px" height="100px"
                                    alt="{{ $item->product->name }}"></td>
                            <td>{{ $item->product->name }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->prod_id }}">
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1">
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                            </td>
                            <td>{{ number_format($item->product->price, 2) }}</td>
                            <td>{{ number_format($item->quantity * $item->product->price, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.remove') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->prod_id }}">
                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="{{ route('checkout') }}" class="btn btn-success">Checkout</a>
        @endif
    </div>
    <script>
       
            // Update Cart Count Dynamically
            function updateCartCount() {
                $.get('{{ route('cart.count') }}', function(data) {
                    $('#cart-count').text(data.cartCount);
                });
            }

        // Add to Cart
        $('.add-to-cart-btn').on('click', function(e) {
            e.preventDefault();
            let productId = $(this).data('id');

            $.ajax({
                url: '{{ route('cart.add') }}',
                method: 'POST',
                data: {
                    id: productId,
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    updateCartCount();
                }
            });
        });
 

    </script>
</body>

</html>
