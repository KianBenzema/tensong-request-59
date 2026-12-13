<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\MusicSearchService;
use Illuminate\Http\Request;

class MusicSearchController extends Controller
{
    public function index(Request $request, MusicSearchService $music)
    {
        $validated = $request->validate([
            'q' => 'required|string|min:2|max:100',
        ]);

        try {
            $result = $music->search($validated['q']);

            if (
                empty($result['tracks']) &&
                !$result['providers']['youtube'] &&
                !$result['providers']['itunes']
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pencarian YouTube dan Apple Music sedang tidak tersedia.',
                ], 503);
            }

            return response()->json([
                'success' => true,
                'tracks' => $result['tracks'],
                'providers' => $result['providers'],
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Pencarian lagu sedang tidak tersedia.',
            ], 503);
        }
    }
}