@extends('layouts.app')
@section('content')
    <div class="container w-50 mx-auto mt-3">
        <h2>Create Product</h2>
        <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 mt-3">
                <label for="image">Image:</label>
                <input type="file" accept="image/*" class="form-control" id="image"  name="image">
            </div>
            <div class="mb-3 mt-3">
                <label for="name">Name:</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror " value="{{ old('name') }}"  id="name" placeholder="Enter name" name="name">
                @error('name')
                <p class="text-danger">
                    {{ $message }}
                </p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="qty">Qty:</label>
                <input type="number" class="form-control @error('qty') is-invalid @enderror" id="qty" placeholder="Enter qty" value="{{ old('qty') }}" name="qty">
                @error('qty')
                <p class="text-danger">
                    {{ $message }}
                </p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="price">Unit Price:</label>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="Enter price" value="{{ old('price') }}" name="price">
                @error('price')
                <p class="text-danger">
                    {{ $message }}
                </p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
