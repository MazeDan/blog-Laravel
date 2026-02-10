<?php

// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
  public function index()
{
    $posts = Post::with('category')
        ->where('is_published', true)
        ->orderByDesc('published_at')
        ->get();

    return view('index', [
        'mainPost'  => $posts->first(),
        'leftPosts' => $posts->slice(1, 2),
        'rightPosts'=> $posts->slice(3, 2),
    ]);
}
}
