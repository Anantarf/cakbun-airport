<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlightSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlightScheduleController extends Controller
{
    public const DAYS = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $type = (string) $request->input('type', '');

        $schedules = FlightSchedule::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('airline', 'like', "%{$search}%")
                    ->orWhere('flight_number', 'like', "%{$search}%")
                    ->orWhere('route_from', 'like', "%{$search}%")
                    ->orWhere('route_to', 'like', "%{$search}%");
            }))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.flights.index', compact('schedules', 'search', 'type'));
    }

    public function create(): View
    {
        $flight = new FlightSchedule([
            'type' => 'keberangkatan',
            'is_active' => true,
            'sort_order' => 0,
            'days' => self::DAYS,
        ]);
        $dayOptions = self::DAYS;

        return view('admin.flights.form', compact('flight', 'dayOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        FlightSchedule::create($this->validateFlight($request));

        return redirect()->route('admin.flights.index')->with('success', 'Jadwal penerbangan berhasil ditambahkan.');
    }

    public function edit(FlightSchedule $flight): View
    {
        $dayOptions = self::DAYS;

        return view('admin.flights.form', compact('flight', 'dayOptions'));
    }

    public function update(Request $request, FlightSchedule $flight): RedirectResponse
    {
        $flight->update($this->validateFlight($request));

        return redirect()->route('admin.flights.index')->with('success', 'Jadwal penerbangan berhasil diperbarui.');
    }

    public function destroy(FlightSchedule $flight): RedirectResponse
    {
        $flight->delete();

        return redirect()->route('admin.flights.index')->with('success', 'Jadwal penerbangan berhasil dihapus.');
    }

    protected function validateFlight(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['kedatangan', 'keberangkatan'])],
            'airline' => ['required', 'string', 'max:120'],
            'flight_number' => ['required', 'string', 'max:40'],
            'route_from' => ['nullable', 'string', 'max:150'],
            'route_to' => ['nullable', 'string', 'max:150'],
            'departure_time' => ['nullable', 'date_format:H:i'],
            'arrival_time' => ['nullable', 'date_format:H:i'],
            'days' => ['nullable', 'array'],
            'days.*' => ['string', Rule::in(self::DAYS)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['days'] = $validated['days'] ?? [];

        if ($validated['type'] === 'keberangkatan') {
            $validated['route_from'] = FlightSchedule::AIRPORT_ROUTE;
            $validated['route_to'] = $validated['route_to'] ?: 'Tujuan';
            $validated['arrival_time'] = null;
        } else {
            $validated['route_from'] = $validated['route_from'] ?: 'Asal';
            $validated['route_to'] = FlightSchedule::AIRPORT_ROUTE;
            $validated['departure_time'] = null;
        }

        return $validated;
    }
}
