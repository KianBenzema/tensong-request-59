
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Foto profil user
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
        });

        // 2. Metadata lagu dan sistem antrean
        Schema::table('song_requests', function (Blueprint $table) {
            $table->string('music_provider', 30)->nullable()->after('music_link');
            $table->string('provider_track_id', 191)->nullable()->after('music_provider');
            $table->string('album_name')->nullable()->after('provider_track_id');
            $table->string('album_artwork_url', 2048)->nullable()->after('album_name');
            $table->string('spotify_url', 2048)->nullable()->after('album_artwork_url');
            $table->unsignedInteger('duration_ms')->nullable()->after('spotify_url');

            $table->timestamp('approved_at')->nullable()->after('played_at');
            $table->timestamp('started_at')->nullable()->after('approved_at');
            $table->unsignedInteger('queue_position')->nullable()->after('started_at');

            $table->index(
                ['destination', 'event_id', 'status', 'approved_at'],
                'song_requests_queue_index'
            );

            $table->index(
                ['music_provider', 'provider_track_id'],
                'song_requests_provider_index'
            );
        });

        // 3. Tambahkan status playing
        DB::statement("
            ALTER TABLE song_requests
            MODIFY status ENUM(
                'pending',
                'approved',
                'playing',
                'rejected',
                'played'
            ) NOT NULL DEFAULT 'pending'
        ");

        // 4. Tabel upvote
        Schema::create('song_request_votes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('song_request_id')
                ->constrained('song_requests')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['song_request_id', 'user_id'],
                'song_request_votes_unique'
            );

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('song_request_votes');

        Schema::table('song_requests', function (Blueprint $table) {
            $table->dropIndex('song_requests_queue_index');
            $table->dropIndex('song_requests_provider_index');

            $table->dropColumn([
                'music_provider',
                'provider_track_id',
                'album_name',
                'album_artwork_url',
                'spotify_url',
                'duration_ms',
                'approved_at',
                'started_at',
                'queue_position',
            ]);
        });

        DB::statement("
            ALTER TABLE song_requests
            MODIFY status ENUM(
                'pending',
                'approved',
                'rejected',
                'played'
            ) NOT NULL DEFAULT 'pending'
        ");

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar');
        });
    }
};
