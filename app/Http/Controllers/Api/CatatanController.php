<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CatatanController extends Controller
{
    // GET: Menampilkan semua catatan
    public function index(): JsonResponse
    {
        $catatan = Catatan::orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data catatan berhasil diambil',
            'data' => $catatan
        ], 200);
    }

    // GET: Menampilkan detail catatan
    public function show(string $id): JsonResponse
    {
        $catatan = Catatan::find($id);

        if (!$catatan) {
            return response()->json([
                'success' => false,
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail catatan berhasil diambil',
            'data' => $catatan
        ], 200);
    }

    // POST: Menambahkan catatan
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'required|date_format:Y-m-d',
            'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya',
        ]);

        $catatan = Catatan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil ditambahkan',
            'data' => $catatan
        ], 201);
    }

    // PUT: Memperbarui catatan
    public function update(Request $request, string $id): JsonResponse
    {
        $catatan = Catatan::find($id);

        if (!$catatan) {
            return response()->json([
                'success' => false,
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'required|date_format:Y-m-d',
            'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya',
        ]);

        $catatan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil diperbarui',
            'data' => $catatan
        ], 200);
    }

    // DELETE: Menghapus catatan
    public function destroy(string $id): JsonResponse
    {
        $catatan = Catatan::find($id);

        if (!$catatan) {
            return response()->json([
                'success' => false,
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        $catatan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil dihapus'
        ], 200);
    }
}
