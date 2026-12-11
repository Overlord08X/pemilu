<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

/**
 * Satu baris = satu pemilihan (mis. Ketua, lalu Sekretaris).
 * Nama tabel lama dipertahankan agar migrasi ringan; jangan disamakan dengan "settings" global.
 */
class ElectionSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_title',
        'description',
        'start_time',
        'end_time',
        'is_active',
        'show_live_results',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'is_active' => 'boolean',
            'show_live_results' => 'boolean',
        ];
    }

    private const CURRENT_CACHE_KEY = 'election_setting.current';

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CURRENT_CACHE_KEY);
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
                'show_live_results' => false,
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

    /**
     * @return 'open'|'not_started'|'ended'|'closed'
     */
    public function state(): string
    {
        if (! $this->is_active) {
            return 'closed';
        }

        if (now()->lt($this->start_time)) {
            return 'not_started';
        }

        if (now()->gt($this->end_time)) {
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
