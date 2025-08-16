@php
    $featuredProducts = DB::table('products')->take(5)->get();
    $productList = DB::table('products')->get();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .center {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width:70%;
            height: 25%;
            margin-top: 50px;
        }




    </style>
</head>

<body>
    @include('navbar')
   
    <div class="container">
        <h1 class="text-center mt-5">All Products</h1>
        <div class="row mt-4">
            @foreach ($productList as $product)
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">Price: {{ ($product->price) }}</p>
                            <p class="card-text">{{ $product->description }}</p>
                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $product->prod_id }}">
                                <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                                <button type="submit" class="btn btn-primary w-100">Add to Cart</button>

                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>

</html>
