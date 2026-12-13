<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class MusicSearchService
{
    public function search(string $keyword): array
    {
        return Cache::remember(
            'music_search_' . sha1(mb_strtolower(trim($keyword))),
            now()->addMinutes(10),
            function () use ($keyword) {
                $tracks = [];
                $providers = [
                    'youtube' => true,
                    'itunes' => true,
                ];

                try {
                    $tracks = array_merge(
                        $tracks,
                        $this->searchYouTube($keyword)
                    );
                } catch (Throwable $e) {
                    report($e);
                    $providers['youtube'] = false;
                }

                try {
                    $tracks = array_merge(
                        $tracks,
                        $this->searchItunes($keyword)
                    );
                } catch (Throwable $e) {
                    report($e);
                    $providers['itunes'] = false;
                }

                return [
                    'tracks' => $tracks,
                    'providers' => $providers,
                ];
            }
        );
    }

    private function searchYouTube(string $keyword): array
    {
        $key = config('services.youtube.key');

        if (!$key) {
            throw new \RuntimeException('YouTube API key belum dikonfigurasi.');
        }

        $response = Http::timeout(15)->get(
            'https://www.googleapis.com/youtube/v3/search',
            [
                'part' => 'snippet',
                'type' => 'video',
                'videoCategoryId' => '10',
                'q' => $keyword,
                'maxResults' => 8,
                'regionCode' => 'ID',
                'safeSearch' => 'strict',
                'key' => $key,
            ]
        );

        $response->throw();

        return collect($response->json('items', []))
            ->filter(fn ($item) => !empty($item['id']['videoId']))
            ->map(fn ($item) => [
                'provider' => 'youtube',
                'provider_track_id' => $item['id']['videoId'],
                'title' => $item['snippet']['title'] ?? '',
                'artist' => $item['snippet']['channelTitle'] ?? '',
                'album' => null,
                'artwork' => $item['snippet']['thumbnails']['high']['url']
                    ?? $item['snippet']['thumbnails']['medium']['url']
                    ?? null,
                'music_link' => 'https://www.youtube.com/watch?v=' . $item['id']['videoId'],
                'spotify_url' => null,
                'duration_ms' => null,
            ])
            ->values()
            ->all();
    }

    private function searchItunes(string $keyword): array
    {
        $response = Http::timeout(15)->get(
            'https://itunes.apple.com/search',
            [
                'term' => $keyword,
                'entity' => 'song',
                'limit' => 8,
                'country' => 'ID',
            ]
        );

        $response->throw();

        return collect($response->json('results', []))
            ->map(fn ($track) => [
                'provider' => 'itunes',
                'provider_track_id' => (string) ($track['trackId'] ?? ''),
                'title' => $track['trackName'] ?? '',
                'artist' => $track['artistName'] ?? '',
                'album' => $track['collectionName'] ?? null,
                'artwork' => $track['artworkUrl100'] ?? null,
                'music_link' => $track['trackViewUrl'] ?? null,
                'spotify_url' => null,
                'duration_ms' => $track['trackTimeMillis'] ?? null,
            ])
            ->filter(fn ($track) => $track['title'] !== '')
            ->values()
            ->all();
    }
}