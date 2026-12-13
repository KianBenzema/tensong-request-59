<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();
            $googleId = $googleUser->getId();
            $googleData = $googleUser->getRaw();

            if (
                !$email ||
                !$googleId ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                !($googleData['email_verified'] ?? false)
            ) {
                return redirect()->route('login')
                    ->with('error', 'Your Google email must be verified.');
            }

            // Cari akun yang sebelumnya sudah terhubung ke Google.
            $user = User::where('google_id', $googleId)->first();

            // Jika belum ditemukan, cocokkan dengan email akun lama.
            if (!$user) {
                $user = User::where('email', $email)->first();
            }

            if ($user) {
                // Jangan menghubungkan akun Google berbeda ke akun yang sama.
                if ($user->google_id && $user->google_id !== $googleId) {
                    return redirect()->route('login')
                        ->with('error', 'This account is connected to another Google account.');
                }

                $user->google_id = $googleId;

                if (!$user->email_verified_at) {
                    $user->email_verified_at = now();
                }

                if (!$user->avatar) {
                    $user->avatar = $this->saveGoogleAvatar(
                        $googleUser->getAvatar()
                    );
                }

                $user->save();
            } else {
                $username = $this->generateUsername($email);

                $user = User::create([
                    'name' => $googleUser->getName() ?: $username,
                    'username' => $username,
                    'email' => $email,
                    'password' => Str::random(40),
                    'role' => 'User',
                    'google_id' => $googleId,
                    'email_verified_at' => now(),
                    'avatar' => $this->saveGoogleAvatar(
                        $googleUser->getAvatar()
                    ),
                ]);
            }

            Auth::login($user, true);

            request()->session()->regenerate();

            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('user.dashboard');

        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->with('error', 'Google login failed. Please try again.');
        }
    }

    private function generateUsername(string $email): string
    {
        $emailName = explode('@', $email)[0];

        $base = Str::lower($emailName);
        $base = preg_replace('/[^a-z0-9_]/', '_', $base);
        $base = trim($base, '_');
        $base = Str::limit($base, 24, '');

        if (strlen($base) < 3) {
            $base = 'user_' . $base;
        }

        $username = $base;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = Str::limit($base, 24, '') . '_' . $counter;
            $counter++;
        }

        return $username;
    }

    private function saveGoogleAvatar(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        try {
            $host = parse_url($url, PHP_URL_HOST);

            if (
                !$host ||
                !str_ends_with($host, 'googleusercontent.com')
            ) {
                return null;
            }

            $response = Http::timeout(8)->get($url);

            if (!$response->successful()) {
                return null;
            }

            $contentType = $response->header('Content-Type');
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            $mimeType = strtolower(trim(explode(';', $contentType)[0]));

            if (
                !isset($allowedTypes[$mimeType]) ||
                strlen($response->body()) > 5 * 1024 * 1024
            ) {
                return null;
            }

            $path = 'avatars/google_' . Str::random(40) . '.' . $allowedTypes[$mimeType];

            Storage::disk('public')->put($path, $response->body());

            return $path;

        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }
}