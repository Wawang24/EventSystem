@extends('layouts.app')
@section('content')
<h2>{{ $event->exists ? 'Edit' : 'New' }} Event</h2>
<form method="POST" enctype="multipart/form-data" action="{{ $event->exists ? route('events.update',$event) : route('events.store') }}">
@csrf @if($event->exists) @method('PUT') @endif
<label>Title<input name="title" value="{{ old('title',$event->title) }}" required></label>
<label>Description<textarea name="description">{{ old('description',$event->description) }}</textarea></label>
<label>Location<input name="location" value="{{ old('location',$event->location) }}" required></label>
<label>Date<input type="date" name="event_date" value="{{ old('event_date',optional($event->event_date)->format('Y-m-d')) }}" required></label>
<label>Poster (JPG/PNG, max 2MB)<input type="file" name="poster" accept=".jpg,.jpeg,.png"></label>
<button>Save</button></form>
@endsection
