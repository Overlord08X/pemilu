<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Partisipasi dicatat per pemilihan. Tabel ini tidak pernah menyimpan pilihan suara.
        Schema::create('election_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained('election_settings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('voted_at');
            $table->unique(['election_id', 'user_id']);
        });

        $electionId = DB::table('election_settings')->min('id');

        if ($electionId !== null) {
            $voters = DB::table('users')
                ->where('role', 'user')
                ->where('has_voted', true)
                ->get(['id', 'voted_at']);

            foreach ($voters as $voter) {
                DB::table('election_user')->insert([
                    'election_id' => $electionId,
                    'user_id' => $voter->id,
                    'voted_at' => $voter->voted_at ?? now(),
                ]);
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'has_voted']);
            $table->dropColumn(['has_voted', 'voted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('has_voted')->default(false);
            $table->dateTime('voted_at')->nullable();
            $table->index(['role', 'has_voted']);
        });

        $electionId = DB::table('election_settings')->min('id');

        if ($electionId !== null) {
            $participants = DB::table('election_user')->where('election_id', $electionId)->get(['user_id', 'voted_at']);

            foreach ($participants as $participant) {
                DB::table('users')->where('id', $participant->user_id)->update([
                    'has_voted' => true,
                    'voted_at' => $participant->voted_at,
                ]);
            }
        }

        Schema::dropIfExists('election_user');
    }
};
