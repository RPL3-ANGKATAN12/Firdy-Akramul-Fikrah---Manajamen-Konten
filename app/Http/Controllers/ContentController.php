<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Platform;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContentController extends Controller
{
    // Menampilkan daftar transaksi konten
    public function index()
    {

        $platformOptions = Platform::orderBy('name')->get();
        $categoryOptions = Category::orderBy('name')->get();
        $contents = Content::with([
            'user',
            'platform',
            'category'
        ])->latest()->get();

        return view('contents.index', compact(
            'contents',
            'platformOptions',
            'categoryOptions'
        ));
    }

    // Menampilkan form tambah konten
    public function create()
    {
        $platforms = Platform::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('contents.create', compact(
            'platforms',
            'categories'
        ));
    }

    // Menyimpan konten ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'platform_id' => 'required|exists:platforms,id',
            'category_id' => 'required|exists:categories,id',
            'publish_date' => 'required|date',
            'status' => [
                'required',
                Rule::in([
                    'Direncanakan',
                    'Proses',
                    'Dipublikasi'
                ]),
            ],
        ]);

        $data['user_id'] = $request->user()->id;

        Content::create($data);


        if ($request->input('redirect_to') === 'dashboard') {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Konten berhasil ditambahkan!');
        }

        return redirect()
            ->route('contents.index')
            ->with('success', 'Konten berhasil ditambahkan!');
    }

    // Mengarahkan detail ke halaman edit
    public function show(Content $content)
    {
        return redirect()->route('contents.edit', $content);
    }

    // Menampilkan form edit
    public function edit(Content $content)
    {
        $platforms = Platform::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('contents.edit', compact(
            'content',
            'platforms',
            'categories'
        ));
    }

    // Memperbarui transaksi konten
    public function update(Request $request, Content $content)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'platform_id' => 'required|exists:platforms,id',
            'category_id' => 'required|exists:categories,id',
            'publish_date' => 'required|date',
            'reference_link' => 'nullable|url:http,https|max:2048',
            'script_link' => 'nullable|url:http,https|max:2048',
            'status' => [
                'required',
                Rule::in([
                    'Direncanakan',
                    'Proses',
                    'Dipublikasi'
                ]),
            ],
        ]);

        $content->update($data);

        if ($request->input('redirect_to') === 'dashboard') {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Konten berhasil diperbarui!');
        }

        return redirect()
            ->route('contents.index')
            ->with('success', 'Konten berhasil diperbarui!');
    }

    // Menghapus transaksi konten
    public function destroy(Content $content)
    {
        $content->delete();

        return redirect()
            ->route('contents.index')
            ->with('success', 'Konten berhasil dihapus!');
    }


    public function updateStatus(Request $request, Content $content)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Direncanakan',
                    'Proses',
                    'Dipublikasi'
                ]),
            ],
        ]);

        $content->update([
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('contents.index')
            ->with('success', 'Status konten berhasil diperbarui!');
    }
}
