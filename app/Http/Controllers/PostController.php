<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Clockwork\Storage\Search;

class PostController extends Controller
{
    public function index()
    {

        $title = '';
        if (request('category')) {
            $category = Category::firstWhere('slug', request('category'));
            $title = ' in ' . $category->name;
        }
        if (request('author')) {
            $author = User::firstWhere('username', request('author'));
            $title = ' by ' . $author->name;
        }

        // query untuk form pencarian
        return view('Posts', [
            "title" => " All Posts" . $title,
            "active" => "post",
            //  menampilkan semua posts tanta melihat catgry
            // "posts" => Post::all() ==> menampilkan semua postingan 
            // latest()->get() ==> postingan yang terbaru paling atas
            "posts" => Post::latest()->filter(request(['search', 'category', 'author']))->paginate(7)->withQueryString()

        ]);
    }
    public function show(Post $post)
    {
        return view('post', [
            "title" => "single Post",
            "active" => "post",
            "post" => $post
        ]);
    }
}
