<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AirportStat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AirportStatController extends Controller
{
    public function index(): View
    {
        $stats = AirportStat::query()
            ->orderByDesc('period_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.stats.index', compact('stats'));
    }

    public function create(): View
    {
        $stat = new AirportStat([
            'period_date' => now()->startOfMonth(),
            'passenger_count' => 0,
            'flight_count' => 0,
            'cargo_count' => 0,
            'is_active' => true,
        ]);

        return view('admin.stats.form', compact('stat'));
    }

    public function store(Request $request): RedirectResponse
    {
        AirportStat::create($this->validateStat($request));

        return redirect()->route('admin.stats.index')->with('success', 'Statistik bandara berhasil ditambahkan.');
    }

    public function edit(AirportStat $stat): View
    {
        return view('admin.stats.form', compact('stat'));
    }

    public function update(Request $request, AirportStat $stat): RedirectResponse
    {
        $stat->update($this->validateStat($request));

        return redirect()->route('admin.stats.index')->with('success', 'Statistik bandara berhasil diperbarui.');
    }

    public function destroy(AirportStat $stat): RedirectResponse
    {
        $stat->delete();

        return redirect()->route('admin.stats.index')->with('success', 'Statistik bandara berhasil dihapus.');
    }

    protected function validateStat(Request $request): array
    {
        $validated = $request->validate([
            'period_name' => ['required', 'string', 'max:100'],
            'period_date' => ['required', 'date'],
            'passenger_count' => ['required', 'integer', 'min:0'],
            'flight_count' => ['required', 'integer', 'min:0'],
            'cargo_count' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
