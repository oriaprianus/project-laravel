<?php

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\DashboardPostsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('Home', [
        "title" => "Home",
        "active" => "home"
    ]);
});

Route::get('/About', function () {
    return view('About', [
        "title" => "About",
        "active" => "about",
        "name" => "Ori aja",
        "email" => "Orimanu@gmail.com",
        "image" => "gor.jpg"
    ]);
});
// rout untuk posts yg ditampilkan dihalan blog
Route::get('/Posts', [PostController::class, 'index']);
// membuat single post yg tampil di halan post pada link postingan blog
Route::get('posts/{post:slug}', [PostController::class, 'show']);

Route::get('/categories', function () {
    return view('categories', [
        'title' => 'Post Categories',
        'active' => 'categories',
        'categories' => Category::all()
    ]);
});

//   Routs login
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// routs Registrasi
Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

// routs dashboard
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth');

//* route untuk slug js yang ada di folder create'/dashboard/posts/createSlug 
route::get('/dashboard/posts/checkSlug', [DashboardPostsController::class, 'checkSlug'])->middleware('auth');

//* routs DashboardPostsController untuk backend
Route::resource('/dashboard/posts', DashboardPostsController::class)->middleware('auth');

// * rauts AdminCategory
Route::resource('dashboard/categories', AdminCategoryController::class)->except('show')->middleware('can:admin');

// route yang akan mengarah ke kategory
// Route::get('/categories/{category:slug}', function (Category $category) {
//     return view('posts', [
//         'title' => "Post by Category :$category->name",
//         'active' => 'categories',
//         'posts' => $category->posts->load('category', 'author'),
//         // 'category' => $category->name 
//     ]);
// });
// Route::get('/authors/{author:username}', function (User $author) {
//     return view('posts', [
//         'title' => "Post By Author:$author->name",
//         'active' => 'posts',
//         'posts' => $author->posts->load('category', 'author'),
//     ]);
// });
