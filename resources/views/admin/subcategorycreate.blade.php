<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Subcategory</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="row">
        <div class="col-2">
            @include('admin.index')
        </div>
        <div class="col-10">
            @include('admin.home')

            <div class="container text-bg-light p-3 border border-secondary-subtle mt-3">

                <h1>Add New SubCategory</h1>
                <a href="{{ route('admin.subcategories.list') }}" class="btn btn-success">View SubCategory List</a>
                <br><br>
                <form action="{{ route('admin.subcategories.store') }}" method="POST" enctype="multipart/form-data"
                    id="categoryForm">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="cate_id" class="form-label">Category:</label>
                            <select name="cate_id" id="cate_id" class="form-select">
                                @if ($categories->isNotEmpty())
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            @if (old('cate_id') == $category->id) selected @endif>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">No categories available</option>
                                @endif
                            </select>
                        </div>


                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Subcategory:</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Subcategory"
                                value="{{ old('name') }}">
                            @if ($errors->has('name'))
                                <div style="color:red">
                                    {{ $errors->first('name') }}
                                </div>
                            @endif
                        </div>
                    </div>
           
            <div class="row">
                <div class="mb-3 col-6">
                    <label for="" class="form-label">Image:</label>
                    <input type="file" name="image" class="form-control" placeholder="Upload Category Image">
                    @if ($errors->has('image'))
                        <div style="color:red">
                            {{ $errors->first('image') }}
                        </div>
                    @endif
                </div>

            </div>
            <div class="mb-3">
                <button class="btn btn-primary mt-3">Add</button>
            </div>
            </form>
        </div>
        </div>
    </div>

    </div>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
