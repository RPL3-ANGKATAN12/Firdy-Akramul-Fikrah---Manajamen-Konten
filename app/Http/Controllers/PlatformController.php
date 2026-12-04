<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlatformController extends Controller
{
    public function index()
    {
        $platforms = Platform::orderBy('id')->get();

        return view('platforms.index', compact('platforms'));
    }

    public function create()
    {
        return view('platforms.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:platforms,name',
        ]);

        Platform::create($data);

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Platform berhasil ditambahkan!');
    }

    public function show(Platform $platform)
    {
        return redirect()->route('platforms.edit', $platform);
    }

    public function edit(Platform $platform)
    {
        return view('platforms.edit', compact('platform'));
    }

    public function update(Request $request, Platform $platform)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('platforms', 'name')->ignore($platform->id),
            ],
        ]);

        $platform->update($data);

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Platform berhasil diperbarui!');
    }

    public function destroy(Platform $platform)
    {
        if ($platform->contents()->exists()) {
            return redirect()
                ->route('platforms.index')
                ->with('error', 'Platform masih digunakan oleh konten.');
        }

        $platform->delete();

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Platform berhasil dihapus!');
    }
}
