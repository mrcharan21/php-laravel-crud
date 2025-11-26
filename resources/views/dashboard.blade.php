@extends('layout')

@section('content')

<h2>Welcome, {{ Auth::user()->name }}</h2>

<a href="/logout" class="btn btn-danger mt-3">Logout</a>

@endsection
