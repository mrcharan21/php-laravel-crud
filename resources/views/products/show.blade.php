@extends('layouts.app')

@section('title','View Product')

@section('content')
<h2>{{ $product->name }}</h2>
<p><strong>Price:</strong> ₹{{ number_format($product->price,2) }}</p>
<p>{{ $product->description }}</p>

<a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
<a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
@endsection
