
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('song_request_submissions', function (Blueprint $table) {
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
                'song_request_submission_unique'
            );

            $table->index('user_id');
        });

        DB::table('song_requests')
            ->select('id', 'user_id', 'created_at', 'updated_at')
            ->orderBy('id')
            ->chunk(500, function ($requests) {
                $submissions = [];

                foreach ($requests as $request) {
                    $submissions[] = [
                        'song_request_id' => $request->id,
                        'user_id' => $request->user_id,
                        'created_at' => $request->created_at,
                        'updated_at' => $request->updated_at,
                    ];
                }

                DB::table('song_request_submissions')
                    ->insertOrIgnore($submissions);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('song_request_submissions');
    }
};
