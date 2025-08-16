<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="row">
        <div class="col-2">
            @include('admin.index')
        </div>
        <div class="col-10">
            
        @include('admin.home')
            <div class="container text-bg-light p-3 border border-secondary-subtle">
                <h1>Add New Product</h1>
                <a href="{{route('admin.products.list')}}" class="btn btn-success">View Product List</a>
                <br><br>
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
                    id="categoryForm">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Name:</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Category Name"
                                value="{{ old('name') }}">
                            @if($errors->has('name'))
                                <div style="color:red">
                                    {{ $errors->first('name') }}
                                </div>
                            @endif
                        </div>
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Category:</label>
                            <select name="cate_id" id="cate_id" class="form-select">
                                @if($categories->isNotEmpty())
                                    @foreach ($categories as $category)
                                        <option value="{{$category->cate_id}}">{{$category->name}}</option>

                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Subcategory:</label>
                            <select name="subcate_id" id="subcate_id" class="form-select">
                                @if($subcategories->isNotEmpty())
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{$subcategory->subcate_id}}">{{$subcategory->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Price:</label>
                            <input type="text" name="price" class="form-control" placeholder="Enter Product price"
                                value="{{ old('price') }}">
                            @if($errors->has('price'))
                                <div style="color:red">
                                    {{ $errors->first('price') }}
                                </div>
                            @endif
                        </div>


                    </div>
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Discount:</label>
                            <input type="text" name="discount" class="form-control" placeholder="Enter Product discount"
                                value="{{ old('discount') }}">
                            @if($errors->has('discount'))
                                <div style="color:red">
                                    {{ $errors->first('discount') }}
                                </div>
                            @endif
                        </div>
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Description:</label>
                            <input type="text" name="description" class="form-control"
                                placeholder="Enter Product description" value="{{ old('description') }}">
                            @if($errors->has('description'))
                                <div style="color:red">
                                    {{ $errors->first('description') }}
                                </div>
                            @endif
                        </div>


                    </div>
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Features:</label>
                            <input type="text" name="features" class="form-control" placeholder="Enter Product features"
                                value="{{ old('features') }}">
                            @if($errors->has('features'))
                                <div style="color:red">
                                    {{ $errors->first('features') }}
                                </div>
                            @endif
                        </div>
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Stock:</label>
                            <input type="text" name="stock" class="form-control" placeholder="Enter Product stock"
                                value="{{ old('stock') }}">
                            @if($errors->has('stock'))
                                <div style="color:red">
                                    {{ $errors->first('stock') }}
                                </div>
                            @endif
                    </div>
            </div>
            <div class="mb-3 col-6">
                            <label for="" class="form-label">Image:</label>
                            <input type="file" name="image" class="form-control" placeholder="Enter Product image"
                                value="{{ old('image') }}">
                            @if($errors->has('image'))
                                <div style="color:red">
                                    {{ $errors->first('image') }}
                                </div>
                            @endif
                    </div>

            <div class="mb-3">
                <button class="btn btn-primary mt-3">Add</button>
            </div>
            </form>

        </div>
    </div>

    </div>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>