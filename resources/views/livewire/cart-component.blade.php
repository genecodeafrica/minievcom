<div class="container py-5">
    <h2 class="fw-bold mb-4">Shopping Cart</h2>

    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (empty($cart))
        <div class="alert alert-info">Your cart is empty.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $productId => $item)
                        <tr>
                            <td>{{ $item['title'] }}</td>
                            <td>${{ number_format($item['price'], 2) }}</td>
                            <td>
                                <input type="number" class="form-control" wire:model.lazy="cart.{{ $productId }}.quantity" min="1" wire:change="updateQuantity({{ $productId }}, $event.target.value)">
                            </td>
                            <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" wire:click="removeFromCart({{ $productId }})">Remove</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <h3 class="fw-bold">Total: ${{ number_format($total, 2) }}</h3>
            <button type="button" class="btn btn-success" wire:click="confirmOrder">Confirm Order</button>
        </div>
    @endif
</div>