<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    // Ambil semua ulasan
public function index()
{
   $reviews = Review::latest()->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
}



    // Simpan ulasan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string',
            'name' => 'required|string|max:100',
            'city' => 'required|string|max:100',
        ]);

        $review = Review::create($validated);

        return response()->json([
            'message' => 'Ulasan berhasil disimpan',
            'data' => $review
        ], 201);
    }

    // Tampilkan ulasan tertentu
    public function show($id)
    {
        $review = Review::findOrFail($id);
        return response()->json($review, 200);
    }


    // Hapus ulasan
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return response()->json([
            'message' => 'Ulasan berhasil dihapus'
        ], 200);
    }
}
