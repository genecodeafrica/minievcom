<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('theme_asset/home/css/home.css') }}" />

    <title>{{ $title ?? config('app.name', 'Miniecom') }}</title>
    @livewireStyles
</head>
<body>
    <div id="header">
        <div class="container">
            <div class="nav-bar">
                <a href="{{ route('products.browse') }}" class="logo">
                    <img src="{{ asset('theme_asset/home/img/logo.png') }}" alt="{{ config('app.name') }}" />
                </a>

                <div class="d-flex align-items-center">
                    <a href="{{ route('cart') }}" class="theme-wrap me-3 text-decoration-none position-relative">
                        <div class="theme-icon-wrap">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>
                        @if (!empty($sharedCartCount))
                            <span class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle">{{ $sharedCartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <div class="navmenus">
                <div class="nav-links">
                    <a href="{{ route('products.browse') }}">Home</a>
                    <div class="dropdown">
                        <a href="#!" class="dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                        <ul class="dropdown-menu">
                            @forelse($sharedCategories as $category)
                                <li><a class="dropdown-item" href="{{ route('category.show', $category->id) }}">{{ $category->name }}</a></li>
                            @empty
                                <li><span class="dropdown-item">No categories</span></li>
                            @endforelse
                        </ul>
                    </div>
                    @auth
                        <a href="{{ route('cart') }}">Cart</a>
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
                <div class="nav-toggler">
                    <i class="bx bx-menu-alt-right"></i>
                </div>
            </div>
        </div>
    </div>

    {{ $slot ?? '' }}

    @yield('content')

    <footer id="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <a href="{{ route('products.browse') }}" class="logo">
                        <img src="{{ asset('theme_asset/home/img/logocolor.png') }}" style="width: 175px;" alt="{{ config('app.name') }}" />
                    </a>
                    <p class="footer-desc">Single vendor eCommerce experience powered by Laravel and Livewire.</p>
                </div>
                <div class="col-lg-3 mb-5 mb-lg-0">
                    <ul class="footer-list">
                        <h2 class="title">Categories</h2>
                        @forelse($sharedCategories->take(5) as $category)
                            <li><a href="{{ route('category.show', $category->id) }}">{{ $category->name }}</a></li>
                        @empty
                            <li>No categories yet</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-lg-3 mb-5">
                    <ul class="footer-list">
                        <h2 class="title">Legals</h2>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Privacy policy</a></li>
                        <li><a href="#">Cookie policy</a></li>
                        <li><a href="#">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <div class="backdrop-filter"></div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('theme_asset/home/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('theme_asset/home/js/home.js') }}"></script>
    @livewireScripts
</body>
</html>
