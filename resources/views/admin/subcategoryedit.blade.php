<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Subcategory</title>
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

                <h1>Update Subcategory</h1>
                <form action="{{ route('admin.subcategories.subupdate') }}" method="POST" enctype="multipart/form-data"
                    id="categoryForm">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-6">
                        <input type="hidden" name="id" value="{{$subcategory->subcate_id}}" class="form-label">
                            <label for="" class="form-label">Name:</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Category Name"
                                value="{{ old('name', $subcategory->name) }}">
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
                                  
                                </select>
                                @endif
                            </div>
                            
                    </div>
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="" class="form-label">Image:</label>
                            <input type="file" name="image" class="form-control" placeholder="Upload subcategory Image">
                        </div>
                        <div class="col-6">
                    @if ($subcategory->image)
                        <p>Current Image:</p>
                        <img src="{{ Storage::url($subcategory->image) }}" alt="Current image"
                            style="width: 150px; height: 150px;">
                    @endif
                </div>
                        
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary mt-3">Update</button>
                    </div>
                </form>

            </div>
        </div>

    </div>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
