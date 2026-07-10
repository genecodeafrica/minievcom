<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use App\Models\Category;
use App\Models\Product;

class AddProductComponent extends Component
{
   use WithFileUploads;

    public $title, $description, $price, $categories, $category_id;

    #[Validate('required|image|max:2048')]
    public $image;

    public function mount()
    {
        $this->categories = Category::all();
    }

    public function saveProduct()
    {
        $this->validate();

        $path = $this->image->store('products', 'public');

        Product::create([
            'title' => $this->title,
            'category_id' => $this->category_id,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $path,
        ]);

        session()->flash('message', 'Product added successfully!');
    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.add-product-component');
    }
}