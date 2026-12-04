<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Platform;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKonten = Content::count();

        $direncanakan = Content::where(
            'status',
            'Direncanakan'
        )->count();

        $dalamProses = Content::where(
            'status',
            'Proses'
        )->count();

        $dipublikasi = Content::where(
            'status',
            'Dipublikasi'
        )->count();

        $totalPlatform = Platform::count();
        $totalKategori = Category::count();

        $kontenTerbaru = Content::with([
            'platform',
            'category',
            'user'
        ])->latest()->take(5)->get();

        $platformOptions = Platform::orderBy('name')->get();
        $categoryOptions = Category::orderBy('name')->get();

        return view('dashboard', compact(
            'totalKonten',
            'direncanakan',
            'dalamProses',
            'dipublikasi',
            'totalPlatform',
            'totalKategori',
            'kontenTerbaru',
            'platformOptions',
            'categoryOptions'
        ));
    }
}
