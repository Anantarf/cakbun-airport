<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Services\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AirlineController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $airlines = Airline::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('routes', 'like', "%{$search}%");
            }))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.airlines.index', compact('airlines', 'search'));
    }

    public function create(): View
    {
        $airline = new Airline(['is_active' => true, 'sort_order' => 0]);

        return view('admin.airlines.form', compact('airline'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAirline($request);

        if ($request->hasFile('logo_file')) {
            $data['logo'] = AdminImageUploader::storeAsWebp($request->file('logo_file'), 'airlines');
        }

        Airline::create($data);

        return redirect()->route('admin.airlines.index')->with('success', 'Maskapai / mitra berhasil ditambahkan.');
    }

    public function edit(Airline $airline): View
    {
        return view('admin.airlines.form', compact('airline'));
    }

    public function update(Request $request, Airline $airline): RedirectResponse
    {
        $data = $this->validateAirline($request, $airline);

        if ($request->boolean('remove_logo')) {
            $data['logo'] = null;
        }

        if ($request->hasFile('logo_file')) {
            $data['logo'] = AdminImageUploader::storeAsWebp($request->file('logo_file'), 'airlines');
        }

        $airline->update($data);

        return redirect()->route('admin.airlines.index')->with('success', 'Maskapai / mitra berhasil diperbarui.');
    }

    public function destroy(Airline $airline): RedirectResponse
    {
        $airline->delete();

        return redirect()->route('admin.airlines.index')->with('success', 'Maskapai / mitra berhasil dihapus.');
    }

    protected function validateAirline(Request $request, ?Airline $airline = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => Str::slug($slugInput !== '' ? $slugInput : (string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('airlines', 'slug')->ignore($airline?->id)],
            'routes' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        unset($validated['logo_file']);

        return $validated;
    }
}
