<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\QueueService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PublicQueueController extends Controller
{
    public function index(Request $request, QueueService $queueService)
    {
        $destination = $request->query('destination', 'rados');

        abort_unless(in_array($destination, ['rados', 'event']), 404);

        $events = Event::where('is_active', true)
            ->orderBy('event_date')
            ->get();

        $eventId = $destination === 'event'
            ? $request->integer('event_id') ?: null
            : null;

        if ($eventId && !$events->contains('id', $eventId)) {
            abort(404);
        }

        $queue = $destination === 'event' && !$eventId
            ? new Collection()
            : $queueService->getQueue($destination, $eventId);

        return view('public.queue', compact(
            'queue',
            'events',
            'destination',
            'eventId'
        ));
    }
}
