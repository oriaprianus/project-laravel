<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DashboardPostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index()
    { 
        
        return view('dashboard.posts.index', [
            'Posts' => Post::where('user_id', auth()->user()->id)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    //* menangani form create post yg ada di dashboard
    public function create()
    {
        return view('dashboard.posts.create', [
            'categories' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    //* fn store menerima request atau nilai dari form create untuk disimpan
    // * store untuk memproses data
    public function store(Request $request)
    {

        // *return $request->file('image')->store('post-images'); baris ini untuk mengecek file image yang diupload
        $validateData = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:posts',
            'category_id' => 'required',
            'image' => 'image|file|max:1024',
            'body' => 'required'       
        ]);

        if ($request->file('image')) {
            $validateData['image'] = $request->file('image')->store('post-images');
        }

        $validateData['user_id'] = Auth()->user()->id;
        $validateData['excerpt'] = Str::limit (strip_tags($request->body), 200);

        Post::create($validateData);

        return redirect('/dashboard/posts')->with('success', 'New Post has been added');
    
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    // * menangani tombol lihat pada my posts sebelum masuk kehalaman show.blade.php 
    public function show(Post $post)
    {
        if($post->author->id !== auth()->user()->id) {
            abort(403);
    }

        return view('dashboard.posts.show', [
            'post'=> $post
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Post  $posts
     * @return \Illuminate\Http\Response
     */
    // *edit disini untuk menampilkan view yang akan diedit sedangkan update untuk prosesnya
    public function edit(Post $Post)
    {
    //     if($post->author->id !== auth()->user()->id) {
    //         abort(403);
    // }
    
        return view('dashboard.posts.edit', [
            'post'=>$Post,
            'categories' => Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    // * proses edit atau update
    public function update(Request $request, Post $post)
    {
        // * validasi data
        $rules = [
            'title' => 'required|max:255',
            'category_id' => 'required',
            'image' => 'image|file|max:1024',
            'body' => 'required'       
        ];

        if ($request->slug != $post->slug) {
            $rules['slug'] = 'required|unique:posts';
        }

        // * ini update setelah diverivikasi
        $validateData = $request->validate($rules);

        if ($request->file('image')) {
            if ($request->oldImage) {
                Storage::delete($request->oldImage);
            }
            $validateData['image'] = $request->file('image')->store('post-images');
            
        }

        $validateData['user_id'] = Auth()->user()->id;
        $validateData['excerpt'] = Str::limit (strip_tags($request->body), 200);

        Post::where('id', $post->id)
        ->update($validateData);

        return redirect('/dashboard/posts')->with('success', 'Post has been updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $posts
     * @return \Illuminate\Http\Response
     */

    //  * route  konfirmsi untuk menghapus data 
    public function destroy(Post $Post)
    {
        if ($Post->image) {
            Storage::delete($Post->image);
        }

        Post::destroy($Post->id);
        return redirect('/dashboard/posts')->with('success', 'Post has been deleted!');
    }


   //* checkSlug ini dibuat untuk menerima slug secara otomatis dari title 
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Post::class, 'slug', $request->title, ['unique' => false]);
        return response()->json(['slug' => $slug]);
    }
}
