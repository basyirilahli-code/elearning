<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Okk;

class Ok extends Controller
{
    public function index()
    {
        return response()->json(Okk::all());
    }

    // Tambah User
    public function store(Request $request)
    {
        $topic = Okk::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return response()->json([
            'message' => 'User berhasil ditambah!',
            'data' => $topic
        ]);
    }

    // Hapus User
    public function destroy($id)
    {
        $topic = Okk::find($id);

        if (!$topic) {
            return response()->json([
                'message' => 'Data tidak ketemu'
            ], 404);
        }

        $topic->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }

   // Update User
public function update(Request $request, $id)
{
    $topic = Okk::find($id);

        // Update data (kalau tidak dikirim, pakai data lama)
    $topic->update([
        'title' => $request->title ?? $topic->title,
        'description' => $request->description ?? $topic->description,
        'price' => $request->price ?? $topic->price ,
    ]);

    return response()->json([
        'message' => 'Data berhasil diupdate',
        'data' => $topic
    ]);
}
}