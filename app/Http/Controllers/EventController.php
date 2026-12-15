<?php
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
class EventController extends Controller
{
    // IDOR protection: only owner or admin
    private function authorizeOwner(Event $event): void
    {
        $u = auth()->user();
        if ($event->user_id !== $u->id && ! $u->isAdmin()) {
            Log::warning('IDOR ATTEMPT', ['user' => $u->id, 'event' => $event->id, 'ip' => request()->ip()]);
            abort(403);
        }
    }
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'location' => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'poster' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:2048'],
        ];
    }

    public function index(Request $r)
    {
        $q = trim((string) $r->query('q', ''));
        $events = Event::with('user')
            ->when(! auth()->user()->isAdmin(), fn ($x) => $x->where('user_id', auth()->id()))
            ->when($q !== '', fn ($x) => $x->where('title', 'like', '%'.addcslashes($q, '%_\\').'%')) // parameterized
            ->latest()->paginate(10)->withQueryString();
        return view('events.index', compact('events', 'q'));
    }

    public function create() { return view('events.form', ['event' => new Event]); }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());
        $event = new Event(collect($data)->except('poster')->all());
        $event->user_id = auth()->id();
        if ($r->hasFile('poster')) {
            $event->poster_path = $r->file('poster')->storeAs('posters', bin2hex(random_bytes(16)).'.'.$r->file('poster')->extension(), 'public');
        }
        $event->save();
        return redirect()->route('events.index')->with('ok', 'Event created.');
    }

    public function show(Event $event) { $this->authorizeOwner($event); return view('events.show', compact('event')); }
    public function edit(Event $event) { $this->authorizeOwner($event); return view('events.form', compact('event')); }

    public function update(Request $r, Event $event)
    {
        $this->authorizeOwner($event);
        $data = $r->validate($this->rules());
        $event->fill(collect($data)->except('poster')->all());
        if ($r->hasFile('poster')) {
            if ($event->poster_path) Storage::disk('public')->delete($event->poster_path);
            $event->poster_path = $r->file('poster')->storeAs('posters', bin2hex(random_bytes(16)).'.'.$r->file('poster')->extension(), 'public');
        }
        $event->save();
        return redirect()->route('events.index')->with('ok', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeOwner($event);
        if ($event->poster_path) Storage::disk('public')->delete($event->poster_path);
        $event->delete();
        return redirect()->route('events.index')->with('ok', 'Event deleted.');
    }
}
