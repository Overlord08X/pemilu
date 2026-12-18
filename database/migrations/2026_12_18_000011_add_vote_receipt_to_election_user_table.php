<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('election_user', function (Blueprint $table) {
            // Menyimpan referensi suara terenkripsi (AES-256 via APP_KEY) hanya untuk pembatalan suara anonim saat reset.
            $table->text('vote_receipt')->nullable()->after('voted_at');
        });
    }

    public function down(): void
    {
        Schema::table('election_user', function (Blueprint $table) {
            $table->dropColumn('vote_receipt');
        });
    }
};
