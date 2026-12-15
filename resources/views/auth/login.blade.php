@extends('layouts.app')
@section('cls','narrow')
@section('content')
<h2>Welcome back</h2>
<form method="POST" action="/login">@csrf
<label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password<input type="password" name="password" required></label>
<button style="width:100%">Login</button></form>
<p style="text-align:center;margin:1rem 0 0;font-size:.9rem">No account? <a href="{{ route('register') }}">Register</a></p>
@endsection
