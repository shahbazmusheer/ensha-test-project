@extends('layouts.app')
@section('content')
    <div class="container w-50 mx-auto mt-3">
        <h2>Edit Product</h2>
        <form method="post" action="{{ route('products.update', ['id' => $product->id ]) }}">
            @csrf
            <div class="mb-3 mt-3">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" value="{{$product->name}}" placeholder="Enter name" name="name">
            </div>
            <div class="mb-3">
                <label for="qty">Qty:</label>
                <input type="number" class="form-control" id="qty" value="{{$product->qty}}" placeholder="Enter qty" name="qty">
            </div>
            <div class="mb-3">
                <label for="price">Price:</label>
                <input type="number" class="form-control" id="price" value="{{$product->price}}" placeholder="Enter price" name="price">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
