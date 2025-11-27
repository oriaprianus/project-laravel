<!-- halaman ini menggambil main leyout  -->
@extends('Leyouts/main')

<!-- apapun yang ada dlm section akan masuk menggantikan yield -->
@section('container')

<h1>Halaman About</h1>
<h3>{{ $name }}</h3>
<p> {{ $email }}</p>
<img src="https://source.unsplash.com/1200x400/?" alt="{{ $name }}" width="200" class="img-thumbneil rounded-circle">

@endsection

