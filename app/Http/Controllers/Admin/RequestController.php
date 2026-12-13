<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SongRequest;
use App\Models\RequestHistory;
use App\Notifications\SongRequestStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    public function index()
    {
        $requests = SongRequest::with(['user', 'event'])
            ->withCount('votes')
            ->latest()
            ->get();

        return view('admin.requests.index', compact('requests'));
    }


    public function updateStatus(Request $request, SongRequest $songRequest)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($data['status'] === 'rejected') {
            $deleted = DB::transaction(function () use ($songRequest) {
                $item = SongRequest::whereKey($songRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($item->status !== 'pending') {
                    return false;
                }

                $item->delete();

                return true;
            });

            if (!$deleted) {
                return back()->with('error', 'Request ini sudah diproses.');
            }

            return back()->with(
                'success',
                'Request berhasil ditolak dan dihapus permanen.'
            );
        }

        $updated = DB::transaction(function () use ($data, $songRequest) {
            $item = SongRequest::whereKey($songRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'pending') {
                return false;
            }

            $oldStatus = $item->status;

            $item->update([
                'status' => 'approved',
                'admin_note' => $data['admin_note'] ?? null,
                'reviewed_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            RequestHistory::create([
                'song_request_id' => $item->id,
                'admin_id' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => 'approved',
                'note' => $data['admin_note'] ?? null,
            ]);

            return $item->fresh(['user']);
        });

        if (!$updated) {
            return back()->with('error', 'Request ini sudah diproses.');
        }

        $updated->user->notify(
            new SongRequestStatusNotification($updated)
        );

        return back()->with('success', 'Request berhasil disetujui.');
    }

    public function destroy(SongRequest $songRequest)
    {
        DB::transaction(function () use ($songRequest) {
            $item = SongRequest::whereKey($songRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->delete();
        });

        return back()->with('success', 'Song request berhasil dihapus permanen.');
    }

    public function startPlaying(SongRequest $songRequest)
    {
        $updated = DB::transaction(function () use ($songRequest) {
            $item = SongRequest::whereKey($songRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'approved') {
                return false;
            }

            $item->update([
                'status' => 'playing',
                'started_at' => now(),
            ]);

            RequestHistory::create([
                'song_request_id' => $item->id,
                'admin_id' => auth()->id(),
                'old_status' => 'approved',
                'new_status' => 'playing',
                'note' => 'Lagu mulai diputar.',
            ]);

            return $item->fresh(['user']);
        });

        if (!$updated) {
            return back()->with('error', 'Hanya lagu Approved yang bisa dimulai.');
        }

        $updated->user->notify(
            new SongRequestStatusNotification($updated)
        );

        return back()->with('success', 'Lagu sekarang berstatus Playing.');
    }

    public function markAsPlayed(SongRequest $songRequest)
    {
        $updated = DB::transaction(function () use ($songRequest) {
            $item = SongRequest::whereKey($songRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($item->status, ['approved', 'playing'])) {
                return false;
            }

            $oldStatus = $item->status;

            $item->update([
                'status' => 'played',
                'played_at' => now(),
            ]);

            RequestHistory::create([
                'song_request_id' => $item->id,
                'admin_id' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => 'played',
                'note' => 'Lagu telah selesai diputar.',
            ]);

            return $item->fresh(['user']);
        });

        if (!$updated) {
            return back()->with('error', 'Request tidak bisa ditandai Played.');
        }

        $updated->user->notify(
            new SongRequestStatusNotification($updated)
        );

        return back()->with('success', 'Lagu berhasil ditandai Played.');
    }

    public function history(SongRequest $songRequest)
    {
        $histories = $songRequest->histories()
            ->with('admin')
            ->latest()
            ->get();

        return view('admin.requests.history', compact(
            'songRequest',
            'histories'
        ));
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:song_requests,id',
        ]);

        DB::transaction(function () use ($data) {
            $items = SongRequest::whereIn('id', $data['ids'])
                ->lockForUpdate()
                ->get();

            if ($items->count() !== count($data['ids'])) {
                abort(422, 'Data antrean tidak valid.');
            }

            $first = $items->first();

            foreach ($items as $item) {
                if (
                    $item->destination !== $first->destination ||
                    $item->event_id !== $first->event_id ||
                    !in_array($item->status, ['approved', 'playing'])
                ) {
                    abort(422, 'Antrean harus berasal dari Queue yang sama.');
                }
            }

            foreach ($data['ids'] as $index => $id) {
                SongRequest::whereKey($id)->update([
                    'queue_position' => $index + 1,
                ]);
            }
        });

        return back()->with('success', 'Urutan Queue berhasil diperbarui.');
    }
}
