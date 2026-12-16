<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('election_settings', function (Blueprint $table) {
            $table->dateTime('ended_early_at')->nullable()->after('end_time');
            $table->dateTime('results_confirmed_at')->nullable()->after('show_live_results');
            $table->foreignId('results_confirmed_by')->nullable()->after('results_confirmed_at')
                ->constrained('users')->nullOnDelete();
            $table->string('results_calculation_mode', 20)->nullable()->after('results_confirmed_by');
            $table->unsignedInteger('results_denominator')->nullable()->after('results_calculation_mode');
            $table->text('results_note')->nullable()->after('results_denominator');
            $table->json('official_percentages')->nullable()->after('results_note');
        });
    }

    public function down(): void
    {
        Schema::table('election_settings', function (Blueprint $table) {
            $table->dropForeign(['results_confirmed_by']);
            $table->dropColumn([
                'ended_early_at',
                'results_confirmed_at',
                'results_confirmed_by',
                'results_calculation_mode',
                'results_denominator',
                'results_note',
                'official_percentages',
            ]);
        });
    }
};
