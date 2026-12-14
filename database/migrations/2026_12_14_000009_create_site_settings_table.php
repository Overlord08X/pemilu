<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 120);
            $table->string('voter_login_subtitle', 255);
            $table->text('voter_login_note');
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            'site_name' => mb_substr((string) (config('app.name') ?: 'E-Voting PPI Sakarya'), 0, 120),
            'voter_login_subtitle' => 'Masukkan token pemilih yang diberikan panitia.',
            'voter_login_note' => 'Token hanya dapat digunakan satu kali. Hubungi panitia jika token Anda hilang atau tidak berfungsi.',
            'logo_path' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
