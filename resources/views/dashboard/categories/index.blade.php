@extends('dashboard.leyouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="h2">Post Categories</h1>
    </div>    

@if(session()->has('success'))
  <div class="alert alert-success col-lg-6" role="alert">
    {{ session('success') }} 
  </div>
@endif

    <div class="table-responsive col-lg-6">
      <a href="/dashboard/categories/create" class="btn btn-primary mb-3">Create New Category</a>
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                <th scope="col">No</th>
                <th scope="col">Category Name</th>
                <th scope="col">Actions</th>
                </tr>
            </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                    {{-- tombol lihat --}}
                        <a href="/dashboard/categories/{{ $category->slug }}" class="badge bg-info"><span data-feather="eye" class="align-text-bottom"></span></a>

                        {{-- tombol edit --}}
                        <a href="{{ route('categories.edit', $category) }}" class="badge bg-warning"><span data-feather="edit" class="align-text-bottom"></span></a>
                        
                        {{-- tombol delate  --}}
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                        @method('delete')
                        @csrf
                        <button class="badge bg-danger border-0" onclick="return confirm('Are You Sure?')"><span data-feather="x-circle" class="align-text-bottom"></span></button>
                        </form>
                        {{-- ini tombol delate yang belum diubah ke form --}}
                        {{-- <a href="/dashboard/posts/{{ $Post->slug }}" class="badge bg-danger"><span data-feather="x-circle" class="align-text-bottom"></span></a> --}}
                    </td>
                </tr>
            @endforeach

        </tbody>
        </table>
    </div>


@endsection