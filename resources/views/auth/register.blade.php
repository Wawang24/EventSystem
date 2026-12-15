@extends('layouts.app')
@section('cls','narrow')
@section('content')
<h2>Create account</h2>
<form method="POST" action="/register">@csrf
<label>Name<input name="name" value="{{ old('name') }}" required></label>
<label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password<input type="password" name="password" required></label>
<p style="margin:-.6rem 0 1rem;font-size:.8rem;color:var(--mut)">8+ characters, upper and lower case, number, and symbol.</p>
<label>Confirm Password<input type="password" name="password_confirmation" required></label>
<button style="width:100%">Register</button></form>
@endsection
