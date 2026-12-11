<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Candidate extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(fn (self $candidate) => Cache::forget("election_candidates.{$candidate->election_id}"));
        static::deleted(fn (self $candidate) => Cache::forget("election_candidates.{$candidate->election_id}"));
    }

    /**
     * Daftar kandidat di-cache singkat agar ratusan pemilih yang membuka bilik suara bersamaan
     * tidak membanjiri query yang sama.
     */
    public static function cachedForElection(int $electionId): Collection
    {
        return Cache::remember(
            "election_candidates.{$electionId}",
            30,
            fn () => static::query()
                ->where('election_id', $electionId)
                ->orderBy('candidate_number')
                ->get()
        );
    }

    protected $fillable = [
        'election_id',
        'candidate_number',
        'name',
        'vice_name',
        'photo',
        'vision',
        'mission',
    ];

    public function election(): BelongsTo
    {
        return $this->belongsTo(ElectionSetting::class, 'election_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function label(): string
    {
        return 'Paslon No. '.$this->candidate_number;
    }
}
