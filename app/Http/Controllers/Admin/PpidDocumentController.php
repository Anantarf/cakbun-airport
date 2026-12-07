<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpidDocument;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PpidDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $category = (string) $request->input('category', '');

        $documents = PpidDocument::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ppid.index', compact('documents', 'search', 'category'));
    }

    public function create(): View
    {
        $document = new PpidDocument([
            'is_active' => true,
            'published_at' => now(),
            'sort_order' => 0,
        ]);

        return view('admin.ppid.form', compact('document'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDocument($request);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->storeAs('ppid-documents', Str::ulid().'.'.$file->extension(), MediaStorage::diskName());
        }

        PpidDocument::create($data);

        return redirect()->route('admin.ppid.index')->with('success', 'Dokumen PPID berhasil ditambahkan.');
    }

    public function edit(PpidDocument $ppid): View
    {
        return view('admin.ppid.form', ['document' => $ppid]);
    }

    public function update(Request $request, PpidDocument $ppid): RedirectResponse
    {
        $data = $this->validateDocument($request);

        if ($request->boolean('remove_file')) {
            $data['file_path'] = null;
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->storeAs('ppid-documents', Str::ulid().'.'.$file->extension(), MediaStorage::diskName());
        }

        $ppid->update($data);

        return redirect()->route('admin.ppid.index')->with('success', 'Dokumen PPID berhasil diperbarui.');
    }

    public function destroy(PpidDocument $ppid): RedirectResponse
    {
        $ppid->delete();

        return redirect()->route('admin.ppid.index')->with('success', 'Dokumen PPID berhasil dihapus.');
    }

    protected function validateDocument(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(PpidDocument::CATEGORIES))],
            'description' => ['nullable', 'string', 'max:1000'],
            'external_url' => ['nullable', 'url', 'max:1000'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp', 'max:15360'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        unset($validated['file']);

        return $validated;
    }
}
