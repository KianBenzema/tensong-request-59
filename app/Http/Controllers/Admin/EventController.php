<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'request_deadline' => 'required|date',
        ]);

        Event::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'request_deadline' => 'required|date',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    public function toggleStatus(Event $event)
    {
        $event->update([
            'is_active' => !$event->is_active,
        ]);

        return redirect()->route('admin.events.index')
            ->with(
                'success',
                $event->is_active
                    ? 'Event berhasil diaktifkan kembali!'
                    : 'Event berhasil diselesaikan dan dinonaktifkan!'
            );
    }

    public function destroy(Event $event)
    {
        DB::transaction(function () use ($event) {
            $event->songRequests()->get()->each(function ($songRequest) {
                $songRequest->delete();
            });

            $event->forceDelete();
        });

        return redirect()->route('admin.events.index')
            ->with('success', 'Event dan seluruh song request terkait berhasil dihapus permanen.');
    }
}
