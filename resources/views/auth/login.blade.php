@extends('layouts.app')
@section('content')
<h2>Login</h2>
<form method="POST" action="/login">@csrf
<label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password<input type="password" name="password" required></label>
<button>Login</button></form>
@endsection
