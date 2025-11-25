@extends('layouts.app')

@section('title','Products')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Products</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>

                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" width="80">
                    @else
                        No Image
                    @endif
                </td>

                <td>
                    <a href="{{ route('products.show', $product) }}">
                        {{ $product->name }}
                    </a>
                </td>

                <td>₹{{ number_format($product->price, 2) }}</td>

                <td>{{ $product->description }}</td>

                <td>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


{{ $products->links() }}
@endsection
