
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-2">
                @include('admin.index') <!-- Sidebar content -->
            </div>

            <!-- Main Content -->
            <div class="col-10">
            <div class="container-fluid">
                @include ('admin.home')
                <div class="container">
                    <div class="card border-0 shadow my-5">
                        <div class="card-header bg-light">
                            <h3 class="h5 pt-2">Dashboard</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customers as $customre)
                                        <tr>
                                            <td>{{ $customre->name }}</td>
                                            <td>{{ $customre->email }}</td>
                                            <td>
                                                <a href="{{ route('edit', ['id' => $user->id]) }}"
                                                    class="btn btn-success">Edit</a>
                                                <a href="{{ route('delete', ['id' => $user->id]) }}"
                                                    class="btn btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
</body>

</html>
