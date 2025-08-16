<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .card:hover {
            transform: scale(1.05);
            transition: transform 0.2s ease-in-out;
        }
    </style>
</head>

<body>

    <!-- Dashboard Cards -->
    <div class="row">

        <!-- Sidebar -->
        <div class="col-2">
            @include('admin.index') <!-- Sidebar content -->
        </div>

        <div class="col-10">
            <nav class="navbar navbar-expand-md bg-white shadow-lg bsb-navbar  bsb-navbar-caret"
                style="margin: top 10px;">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <strong>Admin Dashboard</strong>
                    </a>
                    <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-list" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                        </svg>
                    </button>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                        aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav justify-content-end flex-grow-1">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#!" id="accountDropdown"
                                        role="button" data-bs-toggle="dropdown" aria-expanded="false">Hello,
                                        {{ Auth::guard('admin')->user()->name }}</a>
                                    <ul class="dropdown-menu border-0 shadow bsb-zoomIn"
                                        aria-labelledby="accountDropdown">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.logout') }}">Logout</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <div class="row mt-4 mr-3 ml-2">
                <div class="col-xl-3 col-md-6 ">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5>Total Users</h5>
                            <h3>1,234</h3>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#users" class="text-white">View Details</a>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <h5>Total Products</h5>
                            <h3>567</h3>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#products" class="text-white">View Details</a>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <h5>New Orders</h5>
                            <h3>89</h3>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#orders" class="text-white">View Details</a>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5>Pending Issues</h5>
                            <h3>12</h3>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="#analytics" class="text-white">View Details</a>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
