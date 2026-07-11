<div class="container py-5" id="products">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="fw-bold">Browse Products</h1>
            <p class="text-muted">Discover the latest items in our store.</p>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-lg-4">
                <div class="product_card h-100 d-flex flex-column">
                    @if ($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                        <img class="product_img" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                    @endif
                    <div class="pc_content mt-auto">
                        <h2>{{ $product->title }}</h2>
                        <p class="pcc_in">In <a href="{{ $product->category ? route('category.show', $product->category->id) : '#' }}">{{ $product->category->name ?? 'General' }}</a></p>
                        <p class="pcc_price">${{ number_format($product->price, 2) }}</p>
                        <div class="pcc_btns">
                            <button type="button" class="addtocart" wire:click="addToCart({{ $product->id }})">Add to cart</button>
                            <a href="{{ route('product.show', $product->id) }}" class="viewbtn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No products available yet.</div>
            </div>
        @endforelse
    </div>
</div>