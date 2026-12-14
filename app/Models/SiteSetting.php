<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

/**
 * Konfigurasi tampilan situs global (nama aplikasi, teks halaman masuk pemilih, dan logo).
 * Disimpan terpisah dari ElectionSetting karena berlaku lintas periode pemilihan.
 */
class SiteSetting extends Model
{
    public const DEFAULT_SITE_NAME = 'E-Voting PPI Sakarya';

    public const DEFAULT_VOTER_LOGIN_SUBTITLE = 'Masukkan token pemilih yang diberikan panitia.';

    public const DEFAULT_VOTER_LOGIN_NOTE = 'Token hanya dapat digunakan satu kali. Hubungi panitia jika token Anda hilang atau tidak berfungsi.';

    private const CACHE_KEY = 'site_setting.current';

    protected $fillable = [
        'site_name',
        'voter_login_subtitle',
        'voter_login_note',
        'logo_path',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function defaults(): array
    {
        return [
            'site_name' => mb_substr((string) (config('app.name') ?: self::DEFAULT_SITE_NAME), 0, 120),
            'voter_login_subtitle' => self::DEFAULT_VOTER_LOGIN_SUBTITLE,
            'voter_login_note' => self::DEFAULT_VOTER_LOGIN_NOTE,
            'logo_path' => null,
        ];
    }

    public static function currentFresh(): self
    {
        return static::query()->latest('id')->first()
            ?? static::query()->create(static::defaults());
    }

    /**
     * Ambil tampilan situs dari cache Redis agar halaman masuk pemilih tetap ringan saat akses serentak.
     */
    public static function current(): self
    {
        return Cache::remember(self::CACHE_KEY, 60, fn () => static::currentFresh());
    }

    public function hasCustomLogo(): bool
    {
        return filled($this->logo_path);
    }

    public function logoUrl(): string
    {
        return $this->hasCustomLogo()
            ? Storage::disk('public')->url($this->logo_path)
            : Vite::asset('resources/assets/logo-kpu.png');
    }

    public function faviconUrl(): string
    {
        return $this->hasCustomLogo()
            ? Storage::disk('public')->url($this->logo_path)
            : asset('favicon.png');
    }
}
