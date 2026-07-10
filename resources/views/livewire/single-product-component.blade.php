<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('theme_asset/home/img/shoe.png') }}" alt="{{ $product->title }}" class="img-fluid rounded-4">
        </div>
        <div class="col-md-6">
            <h1 class="fw-bold mb-3">{{ $product->title }}</h1>
            <p class="text-muted mb-4">{{ $product->description }}</p>
            <p class="h3 text-success mb-4">Price: ${{ number_format($product->price, 2) }}</p>
            <button type="button" class="addtocart" wire:click="addToCart({{ $product->id }})">Add to cart</button>
            <a class="viewbtn ms-2" href="{{ route('products.browse') }}">Back to shop</a>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success mt-4">{{ session('message') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger mt-4">{{ session('error') }}</div>
    @endif
</div>