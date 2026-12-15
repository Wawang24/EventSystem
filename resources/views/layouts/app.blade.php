<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Event System</title>
<style>body{font-family:system-ui;max-width:900px;margin:2rem auto;padding:0 1rem}nav{display:flex;gap:1rem;align-items:center;border-bottom:1px solid #ccc;padding-bottom:.5rem}
input,textarea{display:block;width:100%;padding:.4rem;margin:.3rem 0 .8rem}button,.btn{padding:.4rem .8rem;cursor:pointer}.err{color:#b00}.ok{color:#080}table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #ddd;padding:.4rem;text-align:left}</style></head><body>
<nav><strong>EventSystem</strong>
@auth <a href="{{ route('events.index') }}">Events</a>
<a href="{{ route('events.create') }}">New</a>
@if(auth()->user()->isAdmin())<a href="{{ route('admin') }}">Admin</a>@endif
<span style="margin-left:auto">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
<form method="POST" action="{{ route('logout') }}">@csrf<button>Logout</button></form>
@else <a href="{{ route('login') }}">Login</a> <a href="{{ route('register') }}">Register</a> @endauth</nav>
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@if($errors->any())<ul class="err">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
@yield('content')</body></html>
