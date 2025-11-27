
@extends('leyouts.main')

@section('container')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <h1 class="mb-3">{{ $post->title }} </h1>

            <p> By. <a href="/Posts?author={{ $post->author->username }}" class="text-decoration-none">{{ $post->author->name }}</a>in <a href="/Posts?category={{ $post->category->slug }}" class="text-decoration-none"> {{ $post->category->name }}</a> </p>

            @if ($post->image)
                <div style="max-height: 350px; overflow:hidden;">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->category->name }}" class="img-fluid ">
                </div>
            @else
                <img src="https://source.unsplash.com/1200x400?{{ $post->category->name }}" alt="{{ $post->category->name }}" class="img-fluid ">
            @endif
            {{-- <img src="https://source.unsplash.com/1200x400?{{ $post->category->name }}" alt="{{ $post->category->name }}" class="img-fluid"> --}}

            <article class="my-3 fs-5">
            {{-- variabel yang di eskeep --}}
            {!! $post->body !!}
        </article>
            <a href="/Posts" class="d-blok mt-3">back to post</a>

        </div>
    </div>
</div>

@endsection

