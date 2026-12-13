<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\AirportStat;
use App\Models\Facility;
use App\Models\FlightSchedule;
use App\Models\Post;
use App\Models\PublicServiceLink;
use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $mitra = $this->partners();

        return view('home', [
            'latestPosts' => $this->latestPosts(),
            'flightSummary' => $this->todayFlightSummary($mitra),
            'serviceLinks' => $this->serviceLinks(),
            'airportStat' => $this->airportStat(),
            'heroImages' => [SiteSettings::imageUrl('hero_image', 'images/hero/hero1.jpg')],
            'facilities' => $this->facilities(),
            'sambutan' => $this->welcomeMessage(),
            'mitra' => $mitra,
        ]);
    }

    private function latestPosts(): Collection
    {
        return Post::query()
            ->published()
            ->latest('published_at')
            ->take(5)
            ->get();
    }

    /** @return array<int, array{id: int, type: string, airline: string, logo: string|null, initials: string, flight_number: string, route: string, time: string}> */
    private function todayFlightSummary(array $partners): array
    {
        $logosByAirline = collect($partners)->pluck('logo', 'nama')->all();

        return $this->todayFlightSchedules()
            ->map(fn (FlightSchedule $flight) => $this->formatFlightSummary($flight, $logosByAirline))
            ->all();
    }

    /** @return SupportCollection<int, FlightSchedule> */
    private function todayFlightSchedules(): SupportCollection
    {
        $todayName = strtolower(now()->locale('id')->dayName);
        $activeTodayQuery = FlightSchedule::query()
            ->active()
            ->whereJsonContains('days', $todayName);

        return collect(['kedatangan', 'keberangkatan'])
            ->flatMap(fn (string $type) => (clone $activeTodayQuery)
                ->where('type', $type)
                ->orderBy('sort_order')
                ->take(5)
                ->get());
    }

    /** @param array<string, string|null> $logosByAirline */
    private function formatFlightSummary(FlightSchedule $flight, array $logosByAirline): array
    {
        $isDeparture = $flight->type === 'keberangkatan';
        $logoPath = $logosByAirline[$flight->airline] ?? null;
        $route = $isDeparture ? $flight->route_to : $flight->route_from;
        $scheduledTime = $isDeparture ? $flight->departure_time : $flight->arrival_time;

        return [
            'id' => $flight->id,
            'type' => $flight->type,
            'airline' => $flight->airline,
            'logo' => $logoPath !== null ? asset($logoPath) : null,
            'initials' => collect(explode(' ', $flight->airline))->map(fn ($word) => mb_substr($word, 0, 1))->take(2)->implode(''),
            'flight_number' => $flight->flight_number ?? '-',
            'route' => $route,
            'time' => $scheduledTime?->format('H:i') ?? '-',
        ];
    }

    private function serviceLinks(): Collection
    {
        return PublicServiceLink::query()
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    private function airportStat(): ?AirportStat
    {
        return AirportStat::query()
            ->where('is_active', true)
            ->latest('period_date')
            ->first();
    }

    /** @return array<int, array{title: string, desc: string, img: string|null}> */
    private function facilities(): array
    {
        /** @var Collection<int, Facility> $facilityRecords */
        $facilityRecords = Facility::query()
            ->orderBy('order')
            ->take(4)
            ->get();

        return $facilityRecords->map(fn (Facility $facility) => [
            'title' => $facility->name,
            'desc' => ! empty($facility->details[0]) ? $facility->details[0] : 'Layanan fasilitas terminal untuk kenyamanan dan kemudahan pengguna jasa.',
            'img' => $facility->image_url,
        ])->all();
    }

    private function welcomeMessage(): array
    {
        $welcomeParagraphs = preg_split('/\R{2,}/', SiteSettings::get('welcome_text')) ?: [];

        return [
            'nama' => SiteSettings::get('welcome_name'),
            'jabatan' => SiteSettings::get('welcome_title'),
            'teks' => array_values(array_filter(array_map('trim', $welcomeParagraphs))),
            'foto' => SiteSettings::imageUrl('welcome_photo', 'images/people/kepala-bandara.jpg'),
        ];
    }

    private function partners(): array
    {
        /** @var Collection<int, Airline> $airlineRecords */
        $airlineRecords = Airline::query()
            ->active()
            ->ordered()
            ->get();
        $dbMitra = $airlineRecords->map(fn (Airline $airline) => [
            'nama' => $airline->name,
            'rute' => $airline->routes,
            'logo' => $airline->logo_url,
            'slug' => $airline->slug,
        ])
            ->toArray();

        return ! empty($dbMitra) ? $dbMitra : collect(config('home.partner_fallbacks'))->map(fn ($item) => [
            'nama' => $item['nama'],
            'rute' => $item['rute'],
            'logo' => asset($item['logo']),
            'slug' => $item['slug'],
        ])->toArray();
    }
}
