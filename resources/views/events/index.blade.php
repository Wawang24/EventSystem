@extends('layouts.app')
@section('content')
<h2>Events</h2>
<form method="GET" action="{{ route('events.index') }}"><input name="q" value="{{ $q }}" placeholder="Search title..." maxlength="100"><button>Search</button></form>
<table><tr><th>Title</th><th>Date</th><th>Location</th><th>Owner</th><th></th></tr>
@forelse($events as $e)
<tr><td>{{ $e->title }}</td><td>{{ $e->event_date->format('M d, Y') }}</td><td>{{ $e->location }}</td><td>{{ $e->user->name }}</td>
<td><a href="{{ route('events.show',$e) }}">View</a> <a href="{{ route('events.edit',$e) }}">Edit</a>
<form method="POST" action="{{ route('events.destroy',$e) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button>Delete</button></form></td></tr>
@empty<tr><td colspan="5">No events found.</td></tr>@endforelse</table>
{{ $events->links() }}
@endsection
