<?php

// app/Http/Controllers/Admin/CategoryController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::all()
        ]);
    }

    public function store(CategoryRequest $request)
    {
        Category::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'css_class' => $request->css_class,
        ]);

        return redirect()->back();
    }
}
