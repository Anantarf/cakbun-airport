<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WeatherController extends Controller
{
    /**
     * BMKG adm4 code for Kel. Kalijaga, Kec. Harjamukti, Kota Cirebon (Bandara Cakrabhuwana).
     */
    private const BMKG_ADM4 = '32.74.03.1001';

    public function __invoke(): JsonResponse
    {
        $payload = Cache::remember('weather:cakrabhuwana', now()->addMinutes(15), function (): array {
            return $this->fetchFromBmkg()
                ?? $this->fetchFromOpenMeteo()
                ?? [
                    'temp' => 28,
                    'desc' => 'Cerah (perkiraan)',
                    'icon' => 'sun',
                    'source' => 'estimate',
                    'is_estimate' => true,
                ];
        });

        return response()->json($payload);
    }

    protected function fetchFromBmkg(): ?array
    {
        try {
            $response = Http::timeout(6)
                ->acceptJson()
                ->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                    'adm4' => self::BMKG_ADM4,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $groups = data_get($response->json(), 'data.0.cuaca', []);
            $slots = collect($groups)->flatten(1)->filter(fn ($item) => is_array($item) && isset($item['t'], $item['datetime']));

            if ($slots->isEmpty()) {
                return null;
            }

            $now = Carbon::now('UTC');
            $closest = $slots->sortBy(function (array $slot) use ($now): float {
                return abs(Carbon::parse($slot['datetime'])->diffInSeconds($now, false));
            })->first();

            $code = (int) ($closest['weather'] ?? 0);
            $localHour = Carbon::now('Asia/Jakarta')->hour;
            $isNight = $localHour < 6 || $localHour >= 18;

            return [
                'temp' => (int) round((float) $closest['t']),
                'desc' => (string) ($closest['weather_desc'] ?? 'Berawan'),
                'icon' => $this->mapBmkgIcon($code, $isNight),
                'source' => 'BMKG',
                'is_estimate' => false,
            ];
        } catch (Throwable) {
            return null;
        }
    }

    protected function fetchFromOpenMeteo(): ?array
    {
        try {
            $response = Http::timeout(6)
                ->acceptJson()
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -6.756583,
                    'longitude' => 108.539964,
                    'current_weather' => 'true',
                    'timezone' => 'Asia/Jakarta',
                ]);

            if (! $response->successful()) {
                return null;
            }

            $current = $response->json('current_weather');
            if (! is_array($current) || ! isset($current['temperature'])) {
                return null;
            }

            $code = (int) ($current['weathercode'] ?? 0);
            $isNight = ((int) ($current['is_day'] ?? 1)) === 0;

            [$desc, $icon] = match (true) {
                $code <= 1 => ['Cerah', $isNight ? 'moon' : 'sun'],
                $code <= 3 => ['Berawan', 'cloud'],
                $code <= 48 => ['Kabut', 'cloud'],
                $code <= 57 => ['Gerimis', 'rain'],
                $code <= 67 || ($code >= 80 && $code <= 82) => ['Hujan', 'rain'],
                $code <= 77 || ($code >= 85 && $code <= 86) => ['Berawan', 'cloud'],
                default => ['Badai Petir', 'lightning'],
            };

            return [
                'temp' => (int) round((float) $current['temperature']),
                'desc' => $desc,
                'icon' => $icon,
                'source' => 'Open-Meteo',
                'is_estimate' => false,
            ];
        } catch (Throwable) {
            return null;
        }
    }

    protected function mapBmkgIcon(int $code, bool $isNight): string
    {
        return match (true) {
            $code === 0 => $isNight ? 'moon' : 'sun',
            in_array($code, [1, 2, 3, 4, 5, 10, 45], true) => 'cloud',
            in_array($code, [95, 97], true) => 'lightning',
            $code >= 60 => 'rain',
            default => 'cloud',
        };
    }
}
