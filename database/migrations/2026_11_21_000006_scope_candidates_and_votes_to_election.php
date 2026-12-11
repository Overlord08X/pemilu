<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            // Nomor urut unik per pemilihan, bukan global.
            $table->dropUnique(['candidate_number']);
            $table->foreignId('election_id')->nullable()->after('id')
                ->constrained('election_settings')->cascadeOnDelete();
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->foreignId('election_id')->nullable()->after('id')
                ->constrained('election_settings')->cascadeOnDelete();
        });

        // Baris lama (dibuat saat aplikasi hanya punya satu pemilihan) menjadi milik pemilihan pertama.
        $electionId = DB::table('election_settings')->min('id');

        if ($electionId !== null) {
            DB::table('candidates')->whereNull('election_id')->update(['election_id' => $electionId]);
            DB::table('votes')->whereNull('election_id')->update(['election_id' => $electionId]);
        }

        Schema::table('candidates', function (Blueprint $table) {
            $table->unsignedBigInteger('election_id')->nullable(false)->change();
            $table->unique(['election_id', 'candidate_number']);
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->unsignedBigInteger('election_id')->nullable(false)->change();
            $table->index(['election_id', 'candidate_id']);
        });
    }

    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex(['election_id', 'candidate_id']);
            $table->dropConstrainedForeignId('election_id');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropUnique(['election_id', 'candidate_number']);
            $table->dropConstrainedForeignId('election_id');
            $table->unique('candidate_number');
        });
    }
};
