<div class="com_card mx-2">
    <h3 class="com_card_title mb-3">Add New Product</h3>

    <form wire:submit.prevent="saveProduct">
        <label class="form_label">Product Title</label>
        <input type="text" class="form-input" wire:model="title" required />

        <label class="form_label mt-2">Category</label>
        <select class="form-input" wire:model="category_id">
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="form_label mt-2">Description</label>
        <textarea class="form-input" wire:model="description" required></textarea>

        <label class="form_label mt-2">Price</label>
        <input type="number" class="form-input" wire:model="price" required />

        <label class="form_label mt-2">Product Image</label>
        <input type="file" class="form-input" wire:model="image" required />

        <button class="btn-one mt-3" type="submit">Add Product</button>
    </form>

    @if (session()->has('message'))
        <div class="alert alert-success mt-3">{{ session('message') }}</div>
    @endif
</div>