<!-- halaman ini menggambil main leyout  -->
@extends ('Leyouts/main')

<!-- apapun yang ada dlm section akan masuk menggantikan yield -->
@section('container')
<h1 class="mb-5">Post Categories</h1>

<div class="container">
    <div class="row">
        @foreach ($categories as $category)
        <div class="col-md-4">
            <a href="/Posts?category={{ $category->slug }}">
                <div class="card text-white bg-dark">
                    <img src="https://source.unsplash.com/500x500?{{ $category->name }}" class="card-img" alt="{{ $category->name }}" class="img-fluid">
                    <div class="card-img-overlay d-flex align-items-center p-0">
                    <h5 class="card-title text-center flex-fill p-4 fs-3" style="background-color: rgba(0,0,0,0.7)">{{ $category->name }}</h5> 
                    </div>
                </div>
            </a>
        </div> 
        @endforeach
    </div>
</div>

{{-- @foreach ($categories as $category)
    <ul>
        <li>
            <a href="/categories/{{$category->slug}}">{{ $category->name }} </a>
        </li>
    </ul>
<h2> 
   
</h2> 


@endforeach --}}

@endsection

