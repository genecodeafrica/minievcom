<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Category $category)
    {
        $category->load('products.category');

        return view('category', compact('category'));
    }
}
