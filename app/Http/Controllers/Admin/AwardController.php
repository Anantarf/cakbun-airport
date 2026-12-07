<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Services\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AwardController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $awards = Award::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('issuer', 'like', "%{$search}%");
            }))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.awards.index', compact('awards', 'search'));
    }

    public function create(): View
    {
        $award = new Award([
            'year' => (int) date('Y'),
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.awards.form', compact('award'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAward($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = AdminImageUploader::storeAsWebp($request->file('image_file'), 'awards');
        }

        Award::create($data);

        return redirect()->route('admin.awards.index')->with('success', 'Penghargaan berhasil ditambahkan.');
    }

    public function edit(Award $award): View
    {
        return view('admin.awards.form', compact('award'));
    }

    public function update(Request $request, Award $award): RedirectResponse
    {
        $data = $this->validateAward($request);

        if ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        if ($request->hasFile('image_file')) {
            $data['image'] = AdminImageUploader::storeAsWebp($request->file('image_file'), 'awards');
        }

        $award->update($data);

        return redirect()->route('admin.awards.index')->with('success', 'Penghargaan berhasil diperbarui.');
    }

    public function destroy(Award $award): RedirectResponse
    {
        $award->delete();

        return redirect()->route('admin.awards.index')->with('success', 'Penghargaan berhasil dihapus.');
    }

    protected function validateAward(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        unset($validated['image_file']);

        return $validated;
    }
}
