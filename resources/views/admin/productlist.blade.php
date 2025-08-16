<!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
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
      
    <div class="container mt-2">
        <h1>Product List</h1>
       

        <div class="mb-3">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add New products</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Description</th>
                    <th>Features</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productlist as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                        <td>{{ $product->subcategory->name ?? 'N/A' }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->discount }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->features }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if ( $product->image)
                                <img src="{{ asset('storage/' .  $product->image) }}" alt="Product Image" style="width: 50px;">
                            @else
                                No Image
                            @endif
                        </td>
                            <td>
                            <a href="{{ route('admin.products.prodedit', ['id' =>  $product->prod_id]) }}" class="btn btn-success btn-sm">Edit</a>
                            <form action="{{ route('admin.products.proddelete', ['id' =>  $product->prod_id]) }}" method="POST" style="display: inline-block;">
                               
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this category?');">Delete</button>
                                    </td>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleStatus(subcategoryId) {
            console.log(subcategoryId);
            // Log the student ID and current status
            console.log(document.getElementById(subcategoryId).checked);
            var status = document.getElementById(subcategoryId).checked;
            // Make the POST request to update the user status
            fetch(`{{ route('admin.subcategories.subuser-status') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', // Include CSRF token
                },
                body: JSON.stringify({ id: subcategoryId, status: status ? 1 : 0})
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const checkbox = document.getElementById(subcategoryId).checked;
                    } else {
                        alert('Failed to update status.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    </script>
</body>

</html>


