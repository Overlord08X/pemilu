<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPERADMIN = 'superadmin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_USER = 'user';

    /** Tanpa karakter ambigu: 0, O, 1, I. */
    public const TOKEN_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'name',
        'identifier',
        'email',
        'password',
        'token',
        'token_sent_at',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'token_sent_at' => 'datetime',
        ];
    }

    public static function generateToken(): string
    {
        do {
            $token = '';

            for ($i = 0; $i < 8; $i++) {
                $token .= self::TOKEN_ALPHABET[random_int(0, strlen(self::TOKEN_ALPHABET) - 1)];
            }
        } while (static::query()->where('token', $token)->exists());

        return $token;
    }

    /**
     * Partisipasi per pemilihan. Tabel pivot hanya mencatat "sudah memilih",
     * tidak pernah menyimpan kandidat pilihan.
     */
    public function elections(): BelongsToMany
    {
        return $this->belongsToMany(ElectionSetting::class, 'election_user', 'user_id', 'election_id')
            ->withPivot('voted_at');
    }

    public function hasVotedIn(?ElectionSetting $election): bool
    {
        return $election !== null && $this->elections()->whereKey($election->id)->exists();
    }

    public function votedAtIn(?ElectionSetting $election): ?CarbonInterface
    {
        if ($election === null) {
            return null;
        }

        $votedAt = $this->elections()->whereKey($election->id)->first()?->pivot?->voted_at;

        return $votedAt ? Carbon::parse($votedAt) : null;
    }

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_SUPERADMIN], true);
    }

    public function isVoter(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    public function homeRouteName(): string
    {
        return $this->isVoter() ? 'vote.index' : 'admin.dashboard';
    }
}
