@extends('layouts.app')
@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between">
            <div class="content">
                <h2>Products</h2>
                <p>The .table-hover class enables a hover state (grey background on mouse over) on table rows:</p>
            </div>
             {{-- Add the new link inside a div for better alignment --}}
            <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('products.searchByImage.form') }}" class="btn btn-info">Search by Image</a>
                <a href="{{ route('products.create') }}" class="d-block btn btn-primary">Create Product</a>
            </div>
            {{-- <div><a href="{{ route('products.create') }}" class="d-block btn btn-primary">Create Product</a></div> --}}
        </div>
        <div class="bg-dark bg-opacity-10 p-3 rounded-2">
            <form action="{{ route('products.index') }}" method="post">
                @csrf
                <h5>Search by User:</h5>
                <div class="d-flex gap-2">
                    <select name="user_id" class="form-select">
                        <option value="-1">--Select User--</option>
                        @foreach($users as $user)
                            <option @if(isset($filtered_user) && ($filtered_user->id == $user->id)) selected @endif value="{{$user->id}}">{{$user->name}}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>

        </div>

        <table class="table table-hover">
            <thead>
            <tr>
                <th>Id</th>
                <th>Image</th>
                <th>Product</th>
                <th>Creator</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Stock Value</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        <img src="{{url('uploads/images/'.$product->image)}}" alt="Product Image" style="height: 80px; border-radius: 20px; border: 1px solid grey;">
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->user->name }}</td>
                    <td>{{ $product->qty }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->stock_value }}</td>
                    <td>
                        <form onsubmit="return confirmDeletion()" action="{{route('products.delete', ['id'=>$product->id ])}}" method="post">
                            @csrf
                            <a href="{{route('products.edit', ['id' => $product->id])}}" class="btn btn-primary">Edit</a>
                            <input type="submit" class="btn btn-danger" value="Delete">
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <script>
        function confirmDeletion(){
            if(confirm('Are you sure, you want to delete this product?')){
                return true
            }
            return false
        }
    </script>
@endsection
