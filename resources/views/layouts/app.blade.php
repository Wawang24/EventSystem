<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Event System</title>
<style>
:root{--em:#047857;--em-d:#064e3b;--em-l:#ecfdf5;--gold:#c9a227;--gold-l:#fbf5dc;--ink:#1f2937;--mut:#6b7280;--line:#e5e7eb}
*{box-sizing:border-box}
body{margin:0;font-family:'Segoe UI',system-ui,sans-serif;background:#f4f7f5;color:var(--ink);line-height:1.5}
header{background:var(--em-d);border-bottom:3px solid var(--gold)}
nav{max-width:960px;margin:auto;padding:.8rem 1rem;display:flex;gap:1.2rem;align-items:center}
nav strong{color:var(--gold);font-size:1.15rem;letter-spacing:.5px;margin-right:.5rem}
nav a{color:#d1fae5;text-decoration:none;font-size:.95rem}nav a:hover{color:var(--gold)}
nav span{margin-left:auto;color:#a7f3d0;font-size:.85rem}
nav form{margin:0}nav button{background:transparent;color:var(--gold);border:1px solid var(--gold);padding:.3rem .8rem}
nav button:hover{background:var(--gold);color:var(--em-d)}
main{max-width:960px;margin:1.5rem auto;padding:1.5rem 1.8rem;background:#fff;border:1px solid var(--line);border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,.05)}
main.narrow{max-width:420px;margin-top:3rem}
h2{margin:0 0 1.2rem;color:var(--em-d);padding-bottom:.5rem;border-bottom:2px solid var(--gold);display:inline-block}
label{display:block;font-size:.9rem;font-weight:600;color:var(--em-d)}
input,textarea{width:100%;padding:.55rem .7rem;margin:.3rem 0 1rem;border:1px solid #d1d5db;border-radius:6px;font:inherit}
input:focus,textarea:focus{outline:none;border-color:var(--em);box-shadow:0 0 0 3px rgba(4,120,87,.15)}
button,.btn{background:var(--em);color:#fff;border:0;border-radius:6px;padding:.5rem 1.1rem;font:inherit;cursor:pointer}
button:hover,.btn:hover{background:var(--em-d)}
main a{color:var(--em);text-decoration:none;font-weight:500}main a:hover{color:var(--gold);text-decoration:underline}
table{width:100%;border-collapse:collapse;margin-top:1rem;font-size:.93rem}
th{background:var(--em-l);color:var(--em-d);text-align:left;padding:.6rem;border-bottom:2px solid var(--gold)}
td{padding:.6rem;border-bottom:1px solid var(--line)}tr:hover td{background:#fafdfb}
td form{display:inline}td form button{background:transparent;color:#b91c1c;border:1px solid #fca5a5;padding:.15rem .6rem;font-size:.85rem}
td form button:hover{background:#b91c1c;color:#fff}
main>form[method=GET]{display:flex;gap:.5rem}main>form[method=GET] input{margin:0}
.ok{background:var(--em-l);color:var(--em-d);border-left:4px solid var(--em);padding:.6rem 1rem;border-radius:4px;max-width:960px;margin:1rem auto 0}
.err{background:#fef2f2;color:#991b1b;border-left:4px solid #dc2626;padding:.6rem 1rem .6rem 2rem;border-radius:4px;margin:0 0 1rem}
img{border-radius:8px;border:1px solid var(--line)}
@media(max-width:640px){nav{flex-wrap:wrap}main{margin:1rem .6rem;padding:1rem}}
</style></head><body>
<header><nav><strong>EventSystem</strong>
@auth <a href="{{ route('events.index') }}">Events</a>
<a href="{{ route('events.create') }}">New Event</a>
@if(auth()->user()->isAdmin())<a href="{{ route('admin') }}">Admin</a>@endif
<span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
<form method="POST" action="{{ route('logout') }}">@csrf<button>Logout</button></form>
@else <a href="{{ route('login') }}">Login</a> <a href="{{ route('register') }}">Register</a> @endauth</nav></header>
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
<main class="@yield('cls')">
@if($errors->any())<ul class="err">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
@yield('content')</main></body></html>
