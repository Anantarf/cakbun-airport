<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class SiteSettings
{
    public const CACHE_KEY = 'site_settings.all';

    /**
     * Default official values for Bandara Cakrabhuwana (CBN).
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            // Identitas & Visual
            'airport_name' => 'Bandara Cakrabhuwana',
            'airport_official_name' => 'Bandar Udara Cakrabhuwana',
            'unit_name' => 'Kantor UPBU Kelas III Cakrabhuwana Cirebon',
            'iata_code' => 'CBN',
            'icao_code' => 'WICD',
            'logo_header' => 'images/logo-header.png',
            'logo_blu' => 'images/logo-blu.png',
            'hero_image' => 'images/hero/hero1.jpg',

            // Sambutan Kepala Bandara
            'welcome_name' => 'Yudhy Anggara R.B.P., S.E., M.A.',
            'welcome_title' => 'Kepala Kantor UPBU Kelas III Cakrabhuwana Cirebon',
            'welcome_photo' => 'images/people/kepala-bandara.jpg',
            'welcome_text' => implode("\n\n", (array) config('home.welcome.teks', [])),

            // Kontak & Jam Operasional
            'address' => 'Jl. Jenderal Sudirman No. 1, Kel. Kalijaga, Kec. Harjamukti, Kota Cirebon, Jawa Barat 45144',
            'address_short' => 'Jl. Jenderal Sudirman No. 1, Kel. Kalijaga',
            'address_district' => 'Kec. Harjamukti, Kota Cirebon',
            'address_region' => 'Jawa Barat 45144',
            'phone_primary' => '(0231) 484085',
            'phone_secondary' => '(0231) 484540',
            'email' => 'cakrabhuwana_airport@yahoo.co.id',
            'whatsapp' => '',
            'operating_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'operating_notes' => 'Serta mengikuti jadwal latihan terbang (flight training)',

            // Media Sosial & Tautan Resmi
            'instagram_url' => 'https://www.instagram.com/bandara_cakrabhuwanacirebon',
            'facebook_url' => '',
            'youtube_url' => '',
            'tiktok_url' => '',
            'ppid_external_url' => 'https://hubud.kemenhub.go.id/upbu/cakrabhuwana/ppid/kontak',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        $defaults = self::defaults();

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $stored = Cache::rememberForever(self::CACHE_KEY, function (): array {
                return SiteSetting::query()
                    ->pluck('value', 'key')
                    ->map(fn ($val) => (string) ($val ?? ''))
                    ->all();
            });

            $merged = $defaults;
            foreach ($stored as $key => $value) {
                if (array_key_exists($key, $merged) && $value !== '') {
                    $merged[$key] = $value;
                } elseif (in_array($key, ['whatsapp', 'facebook_url', 'youtube_url', 'tiktok_url'], true)) {
                    $merged[$key] = $value;
                }
            }

            return $merged;
        } catch (Throwable) {
            return $defaults;
        }
    }

    public static function get(string $key, ?string $default = null): string
    {
        $all = self::all();

        return $all[$key] ?? ($default ?? '');
    }

    public static function imageUrl(string $key, ?string $fallbackAsset = null): string
    {
        $path = self::get($key);

        if ($path === '') {
            return $fallbackAsset ? asset($fallbackAsset) : '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return MediaStorage::disk()->url($path);
    }

    public static function phoneDigits(?string $phone = null): string
    {
        return preg_replace('/[^0-9+]/', '', $phone ?? self::get('phone_primary')) ?: '0231484085';
    }

    /**
     * @param  array<string, string|null>  $values
     */
    public static function setMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value ?? '',
                    'group' => $group,
                ]
            );
        }

        self::clearCache();

        if (DB::transactionLevel() > 0) {
            DB::afterCommit([self::class, 'clearCache']);
        }
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
