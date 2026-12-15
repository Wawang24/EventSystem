@extends('layouts.app')
@section('content')
<h2>Register</h2>
<form method="POST" action="/register">@csrf
<label>Name<input name="name" value="{{ old('name') }}" required></label>
<label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password (8+, upper/lower, number, symbol)<input type="password" name="password" required></label>
<label>Confirm Password<input type="password" name="password_confirmation" required></label>
<button>Register</button></form>
@endsection
