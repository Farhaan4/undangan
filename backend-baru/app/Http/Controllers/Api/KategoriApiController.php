<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class KategoriApiController extends Controller
{
    // Ambil semua kategori
    public function index()
    {
        // 1. Ambil semua kategori dari database
        $kategoris = Kategori::all();

        // 2. Ubah koleksi data untuk membuat URL foto yang benar
        $transformedKategoris = $kategoris->map(function($kategori) {
            return [
                'id'        => $kategori->id,
                'nama'      => $kategori->nama,
                'deskripsi' => $kategori->deskripsi,
                // Gunakan helper asset() untuk membuat URL lengkap
                'foto'      => $kategori->foto ? asset('storage/' . $kategori->foto) : null,
            ];
        });

        // 3. Kirim data yang sudah diubah sebagai JSON
        return response()->json($transformedKategoris);
    }

    // Ambil detail satu kategori
    public function show(Kategori $kategori)
    {
        // Sebaiknya detail juga diubah agar konsisten
        return response()->json([
            'id'        => $kategori->id,
            'nama'      => $kategori->nama,
            'deskripsi' => $kategori->deskripsi,
            'foto'      => asset('storage/' . $kategori->foto),
        ]);
    }
}
