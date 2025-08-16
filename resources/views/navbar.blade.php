<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Navbar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background-color: #000;
        }

        .navbar .nav-link {
            color: #fff !important;
            margin-right: 15px;

        }

        .navbar .nav-link:hover {
            color: #d4af37 !important;
        }

        .navbar-brand img {
            border-radius: 50%;
        }

        .cart-icon {
            position: relative;
        }

        .cart-icon svg {
            color: #fff;
        }

        .cart-icon .badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background-color: #d4af37;
            color: #fff;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            background-color: #000;
            border: none;
        }

        .dropdown-item {
            color: #fff;
        }

        .dropdown-item:hover {
            background-color: #d4af37;
            color: #000;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Brand/Logo -->
            <a class="navbar-brand" href="#">
                <img src="" alt="Logo" width="40" height="40">
            </a>

            <!-- Toggler for Mobile -->
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Collapsible Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}">Shop</a>

                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="./about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./contactus.php">Contact Us</a>
                    </li>
                        
                                {{-- @if($order) <!-- Check if the $order variable is available -->
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('order.details', ['order' => $order->order_id]) }}">Order Details</a>
                                    </li>
                                @else
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">No Orders</a> <!-- Fallback if no order exists -->
                                    </li>
                                @endif --}}
                     
                        
                  
                    
                    
                    
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('checkout') }}">Checkout</a>
                    </li>


                    <!-- Conditional Login/Logout Links -->
                    @if (Auth::check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Signup</a>
                        </li>
                    @endif

                </ul>

                <!-- Cart Icon -->
                <div class="cart-icon">
                    <a href="{{ route('cart.view') }}" style="text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                            class="bi bi-cart-fill" viewBox="0 0 16 16">
                            <path
                                d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                        </svg>
                        <span class="badge bg-secondary">{{ session('cartCount', 0) }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
      
        $(document).ready(function () {
            // Function to update the cart count dynamically
            function updateCartCount() {
                $.get('{{ route('cart.count') }}', function (data) {
                    $('#cart-count').text(data.cartCount);
                });
            }

            // Dynamically handle cart count updates when adding items
            $('.add-to-cart-btn').on('click', function (e) {
                e.preventDefault();
                let productId = $(this).data('id');

                $.ajax({
                    url: '{{ route('cart.add') }}',
                    method: 'POST',
                    data: {
                        id: productId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function () {
                        updateCartCount();
                    }
                });
            });
        });
  
</script>
</body>

</html>
