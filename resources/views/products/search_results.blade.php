@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2>Similar Image Search Results</h2>
            <p>Showing products visually similar to the image you uploaded.</p>
        </div>
        <a href="{{ route('products.searchByImage.form') }}" class="btn btn-secondary">Search Again</a>
    </div>

    <div class="row my-4">
        <div class="col-md-3">
            <h4>You Searched For:</h4>
            <img src="{{ $searchImageBase64 }}" alt="Searched Image" class="img-fluid rounded shadow">
            <small class="d-block mt-2 text-muted">Match Threshold: {{ $threshold }} (lower is stricter)</small>
        </div>
        <div class="col-md-9">
            <h4>Found Matches:</h4>
            @if(count($similarProducts) > 0)
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Creator</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($similarProducts as $product)
                            <tr>
                                <td>
                                    <img src="{{ url('uploads/images/'.$product->image) }}" alt="Product Image" style="height: 60px; border-radius: 10px;">
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->user->name }}</td>
                                <td>{{ $product->qty }}</td>
                                <td>{{ $product->price }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning" role="alert">
                    <strong>No similar products found.</strong> Try a different image or consider adjusting the similarity threshold in the controller.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
