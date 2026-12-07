<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyReport;
use App\Services\AdminImageUploader;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SurveyReportController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $reports = SurveyReport::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderByDesc('period_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.surveys.index', compact('reports', 'search'));
    }

    public function create(): View
    {
        $report = new SurveyReport([
            'period_date' => now(),
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.surveys.form', compact('report'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateReport($request);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->storeAs('survey-reports', Str::ulid().'.'.$file->extension(), MediaStorage::diskName());
        }

        if ($request->hasFile('cover_image_file')) {
            $data['cover_image'] = AdminImageUploader::storeAsWebp($request->file('cover_image_file'), 'survey-covers');
        }

        SurveyReport::create($data);

        return redirect()->route('admin.surveys.index')->with('success', 'Laporan survei berhasil ditambahkan.');
    }

    public function edit(SurveyReport $survey): View
    {
        return view('admin.surveys.form', ['report' => $survey]);
    }

    public function update(Request $request, SurveyReport $survey): RedirectResponse
    {
        $data = $this->validateReport($request);

        if ($request->boolean('remove_file')) {
            $data['file_path'] = null;
        }
        if ($request->boolean('remove_cover')) {
            $data['cover_image'] = null;
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->storeAs('survey-reports', Str::ulid().'.'.$file->extension(), MediaStorage::diskName());
        }

        if ($request->hasFile('cover_image_file')) {
            $data['cover_image'] = AdminImageUploader::storeAsWebp($request->file('cover_image_file'), 'survey-covers');
        }

        $survey->update($data);

        return redirect()->route('admin.surveys.index')->with('success', 'Laporan survei berhasil diperbarui.');
    }

    public function destroy(SurveyReport $survey): RedirectResponse
    {
        $survey->delete();

        return redirect()->route('admin.surveys.index')->with('success', 'Laporan survei berhasil dihapus.');
    }

    protected function validateReport(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'period_date' => ['nullable', 'date'],
            'external_url' => ['nullable', 'url', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:15360'],
            'cover_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        unset($validated['file'], $validated['cover_image_file']);

        return $validated;
    }
}
