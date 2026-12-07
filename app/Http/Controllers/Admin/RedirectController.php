<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RedirectController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $redirects = Redirect::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('old_path', 'like', "%{$search}%")
                    ->orWhere('new_path', 'like', "%{$search}%");
            }))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.redirects.index', compact('redirects', 'search'));
    }

    public function create(): View
    {
        $redirect = new Redirect([
            'status_code' => 301,
            'is_active' => true,
        ]);

        return view('admin.redirects.form', compact('redirect'));
    }

    public function store(Request $request): RedirectResponse
    {
        Redirect::create($this->validateRedirect($request));

        return redirect()->route('admin.redirects.index')->with('success', 'Aturan redirect berhasil ditambahkan.');
    }

    public function edit(Redirect $redirect): View
    {
        return view('admin.redirects.form', compact('redirect'));
    }

    public function update(Request $request, Redirect $redirect): RedirectResponse
    {
        $redirect->update($this->validateRedirect($request, $redirect));

        return redirect()->route('admin.redirects.index')->with('success', 'Aturan redirect berhasil diperbarui.');
    }

    public function destroy(Redirect $redirect): RedirectResponse
    {
        $redirect->delete();

        return redirect()->route('admin.redirects.index')->with('success', 'Aturan redirect berhasil dihapus.');
    }

    protected function validateRedirect(Request $request, ?Redirect $redirect = null): array
    {
        $oldPath = '/'.ltrim(trim((string) $request->input('old_path', '')), '/');
        $request->merge(['old_path' => $oldPath]);

        $validated = $request->validate([
            'old_path' => ['required', 'string', 'max:255', Rule::unique('redirects', 'old_path')->ignore($redirect?->id)],
            'new_path' => ['required', 'string', 'max:500'],
            'status_code' => ['required', Rule::in([301, 302])],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
