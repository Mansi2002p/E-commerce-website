<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student Details</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <br>
    <div class="container text-bg-light p-3 border border-secondary-subtle">
        <h1>Update page</h1>
        <form action="{{ route('users.update', $users->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-6">
                    <input type="hidden" name="id" value="{{$users->id}}" class="form-label">
                    <label for="">Name:</label>
                    <input type="text" name="name" placeholder="Enter your name"
                        value="{{ old('name', $users->name) }}" class="form-control">
                </div>
                <div class="col-6">
                    <label for="" class="form-label">Email:</label>
                    <input type="text" name="email" placeholder="Enter your email"
                        value="{{ old('email', $users->email) }}" class="form-control">
                </div>
            </div>
           
            
            <button class="btn btn-primary m-4">Update</button>
        </form>
    </div>

    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
