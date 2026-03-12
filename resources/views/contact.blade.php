@extends('layouts.app')

@section('content')

<h2>Contact Form</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/contact">
    @csrf
    
    <input type="text" name="name" placeholder="Enter Name"><br><br>

    <input type="password" name="password" placeholder="Enter Password" id="password"><br><br>

    <button type="submit">Submit</button>
</form>

@endsection