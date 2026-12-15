@extends('layouts.app')
@section('content')
<h2>{{ $event->title }}</h2>
<p>{{ $event->event_date->format('M d, Y') }} — {{ $event->location }}</p>
<p>{{ $event->description }}</p>
@if($event->poster_path)<img src="{{ asset('storage/'.$event->poster_path) }}" alt="poster" style="max-width:100%">@endif
<p><a href="{{ route('events.index') }}">Back</a></p>
@endsection
