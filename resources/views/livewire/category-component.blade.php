<div class="com_card mx-2">
    <h3 class="com_card_title mb-3">Add New Category</h3>

    <form wire:submit.prevent="saveCategory">
        <label class="form_label">Category Name</label>
        <input type="text" class="form-input" wire:model="name" />
        <button class="btn-one mt-3" type="submit">Add Category</button>
    </form>

    @if (session()->has('message'))
        <div class="alert alert-success mt-3">{{ session('message') }}</div>
    @endif

    <div class="com_card mx-2 mt-4">
        <h3 class="com_card_title mb-3">All Categories</h3>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>