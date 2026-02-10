<?php

// app/Http/Controllers/Admin/PostController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', [
            'posts' => Post::with('category')->get()
        ]);
    }

        public function create()
    {
        return view('admin.posts.create', [
            'categories' => Category::all()
        ]);
    }

     public function store(PostRequest $request)
    {
        $imagePath = null;
                $data = $request->validated();


        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')
                ->store('posts', 'public');
        }



        Post::create([
    'category_id'    => $data['category_id'],
    'user_id'        => auth()->id(),
    'title'          => $data['title'],
    'slug'           => Str::slug($data['title']),
    'excerpt'        => $data['excerpt'] ?? null,
    'content'        => $data['content'],
    'featured_image' => $imagePath,
    'rating'         => $data['rating'] ?? null,
    'is_published'   => $request->boolean('is_published'),
    'published_at'   => $request->boolean('is_published') ? now() : null,
]);

        return redirect()->route('posts.create')->with('success', 'Post criado com sucesso!');
    }
}
