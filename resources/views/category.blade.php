@extends('components.layouts.storefront')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="fw-bold">{{ $category->name }}</h1>
            <p class="text-muted">Showing products for this category.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($category->products as $product)
            <div class="col-lg-4">
                <div class="product_card h-100 d-flex flex-column">
                    <img class="product_img" src="{{ $product->image ? asset('storage/' . $product->image) : asset('theme_asset/home/img/shoe.png') }}" alt="{{ $product->title }}">
                    <div class="pc_content mt-auto">
                        <h2>{{ $product->title }}</h2>
                        <p class="pcc_in">In <a href="#">{{ $category->name }}</a></p>
                        <p class="pcc_price">${{ number_format($product->price, 2) }}</p>
                        <div class="pcc_btns">
                            <button class="addtocart">Add to cart</button>
                            <a href="{{ route('product.show', $product->id) }}" class="viewbtn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No products found in this category.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
