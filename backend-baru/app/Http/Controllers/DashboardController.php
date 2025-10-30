<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Template;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data
        $totalKategori = Kategori::count();
        $totalTemplate = Template::count();
        $totalPelanggan = Pelanggan::count();

        // Ambil pelanggan terbaru (misal 5 terakhir)
        $pelangganTerbaru = Pelanggan::with(['template.kategori'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKategori',
            'totalTemplate',
            'totalPelanggan',
            'pelangganTerbaru'
        ));
    }
}
