<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MiniEcom') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('theme_asset/home/css/home.css') }}">
    @livewireStyles
</head>
<body>
    <header id="header">
        <div class="container">
            <nav class="nav-bar">
                <a href="{{ route('products.browse') }}" class="logo">
                    <img src="{{ asset('theme_asset/home/img/logocolor.png') }}" alt="MiniEcom logo">
                </a>
                <div class="navmenus">
                    <ul class="nav-links">
                        <li><a href="{{ route('products.browse') }}">Home</a></li>
                        <li><a href="{{ route('products.browse') }}#products">Products</a></li>
                        @guest
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                        @else
                            <li><a href="{{ route('cart') }}">Cart</a></li>
                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                        @endguest
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer id="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3>MiniEcom</h3>
                    <p class="footer-desc">A simple Laravel + Livewire store to manage products, orders, and cart flow.</p>
                </div>
                <div class="col-md-6">
                    <ul class="footer-list">
                        <li><a href="{{ route('products.browse') }}">Browse products</a></li>
                        @auth
                            <li><a href="{{ route('cart') }}">View cart</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('theme_asset/home/js/home.js') }}"></script>
    @livewireScripts
</body>
</html>
