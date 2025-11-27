<!-- halaman ini menggambil main leyout  -->
@extends ('Leyouts/main')

<!-- apapun yang ada dlm section akan masuk menggantikan yield -->
@section('container')
<h1 class="mb-5">Post Category : {{ $category }}</h1>

@foreach ($posts as $post)
<article class="mb-1">
<h2> 
    <a href="/posts/ {{ $post->slug}}">{{ $post->title }} </a>
</h2> 
<p>{{ $post->excerpt }}</p>
</article>
@endforeach

@endsection

