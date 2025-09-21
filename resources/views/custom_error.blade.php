@extends('layout.mainlayout')
@section('title', 'Vilab')
@section('main')
<h1>Oops! Something Went Wrong</h1>
<p>We apologize for the inconvenience. Please try again later.</p>
<a href="{{ url('/') }}">Go to Homepage</a>

@endsection