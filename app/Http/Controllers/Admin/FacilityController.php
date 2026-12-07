<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $category = (string) $request->input('category', '');

        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search', 'category'));
    }

    public function create(): View
    {
        $facility = new Facility(['order' => 0]);

        return view('admin.facilities.form', compact('facility'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateFacility($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = AdminImageUploader::storeAsWebp($request->file('image_file'), 'facilities');
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $this->validateFacility($request);

        if ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        if ($request->hasFile('image_file')) {
            $data['image'] = AdminImageUploader::storeAsWebp($request->file('image_file'), 'facilities');
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    protected function validateFacility(Request $request): array
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(Facility::CATEGORIES))],
            'name' => ['required', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'details_text' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $lines = preg_split('/\r\n|\r|\n/', (string) ($validated['details_text'] ?? ''));
        $validated['details'] = array_values(array_filter(array_map('trim', $lines ?: [])));
        $validated['order'] = (int) ($validated['order'] ?? 0);

        unset($validated['details_text'], $validated['image_file']);

        return $validated;
    }
}
