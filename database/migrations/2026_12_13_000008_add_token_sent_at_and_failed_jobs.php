<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'token_sent_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('token_sent_at')->nullable()->after('token');
            });
        }

        if (! Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('failed_jobs');

        if (Schema::hasColumn('users', 'token_sent_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('token_sent_at');
            });
        }
    }
};
