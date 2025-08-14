@extends('layouts.app')

@section('content')
<div class="container w-50 mx-auto mt-3">
    <h2>Search by Similar Image</h2>
    <p>Upload an image to find visually similar products in the database.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('products.searchByImage.find') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt-3">
            <label for="search_image" class="form-label">Image to Search:</label>
            <input type="file" accept="image/*" class="form-control" id="search_image" name="search_image" required>
        </div>
        <button type="submit" class="btn btn-primary">Find Similar Products</button>
    </form>
</div>
@endsection
