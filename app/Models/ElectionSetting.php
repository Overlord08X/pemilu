<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Satu baris = satu pemilihan (mis. Ketua, lalu Sekretaris).
 * Nama tabel lama dipertahankan agar migrasi ringan; jangan disamakan dengan "settings" global.
 */
class ElectionSetting extends Model
{
    use HasFactory;

    protected $attributes = [
        'show_live_results' => true,
    ];

    protected $fillable = [
        'election_title',
        'description',
        'start_time',
        'end_time',
        'ended_early_at',
        'is_active',
        'show_live_results',
        'results_confirmed_at',
        'results_confirmed_by',
        'results_calculation_mode',
        'results_denominator',
        'results_note',
        'official_percentages',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'ended_early_at' => 'datetime',
            'is_active' => 'boolean',
            'show_live_results' => 'boolean',
            'results_confirmed_at' => 'datetime',
            'results_denominator' => 'integer',
            'official_percentages' => 'array',
        ];
    }

    private const CURRENT_CACHE_KEY = 'election_setting.current';

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(?int $electionId = null): void
    {
        Cache::forget(self::CURRENT_CACHE_KEY);

        if ($electionId !== null) {
            Cache::forget(self::allVotedCacheKey($electionId));
        }
    }

    public static function allVotedCacheKey(int $electionId): string
    {
        return "election_all_voted.{$electionId}";
    }

    /**
     * Ambil pemilihan aktif langsung dari database tanpa cache.
     * Wajib dipakai di dalam transaksi voting agar penutupan darurat langsung berlaku.
     */
    public static function currentFresh(): self
    {
        return static::query()->where('is_active', true)->latest('id')->first()
            ?? static::query()->latest('id')->first()
            ?? static::query()->create([
                'election_title' => 'Pemilihan',
                'start_time' => now()->subHour(),
                'end_time' => now()->addDay(),
                'is_active' => false,
                'show_live_results' => true,
            ]);
    }

    /**
     * Pemilihan yang sedang berjalan (di-cache singkat agar tahan lonjakan ratusan pengguna).
     * Bila tidak ada yang aktif, pakai yang terbaru agar layar hasil tetap menampilkan arsip terakhir.
     */
    public static function current(): self
    {
        return Cache::remember(self::CURRENT_CACHE_KEY, 5, fn () => static::currentFresh());
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class, 'election_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class, 'election_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'election_user', 'election_id', 'user_id')
            ->withPivot('voted_at');
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'results_confirmed_by');
    }

    public function isResultsConfirmed(): bool
    {
        return $this->results_confirmed_at !== null;
    }

    public function allVotersHaveVoted(): bool
    {
        return Cache::remember(
            self::allVotedCacheKey($this->id),
            3,
            function (): bool {
                $totalVoters = User::query()->where('role', User::ROLE_USER)->count();
                if ($totalVoters === 0) {
                    return false;
                }

                $votedVoters = DB::table('election_user')
                    ->where('election_id', $this->id)
                    ->count();

                return $votedVoters >= $totalVoters;
            }
        );
    }

    /**
     * @return 'open'|'not_started'|'ended'|'closed'
     */
    public function state(): string
    {
        if (! $this->is_active) {
            return 'closed';
        }

        if ($this->ended_early_at !== null || now()->gt($this->end_time)) {
            return 'ended';
        }

        if (now()->lt($this->start_time)) {
            return 'not_started';
        }

        if ($this->allVotersHaveVoted()) {
            return 'ended';
        }

        return 'open';
    }

    public function isOpen(): bool
    {
        return $this->state() === 'open';
    }

    public function stateLabel(): string
    {
        return match ($this->state()) {
            'open' => 'Berlangsung',
            'not_started' => 'Belum Dimulai',
            'ended' => 'Selesai',
            default => 'Ditutup',
        };
    }
}
