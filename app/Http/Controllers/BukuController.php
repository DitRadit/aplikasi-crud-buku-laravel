<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $data = Buku::with(['kategori', 'penerbit'])->get();
        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:100',
            'tahun_terbit' => 'required|digits:4|integer',
            'kategori_id' => 'required|exists:kategoris,id',
            'penerbit_id' => 'required|exists:penerbits,id',
        ]);

        $buku = Buku::create($request->all());

        return response()->json([
            'message' => 'Data buku berhasil ditambahkan',
            'data' => $buku
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $buku = Buku::with(['kategori', 'penerbit'])->find($id);
        return response()->json($buku);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        $request->validate([
            'judul' => 'nullable|string|max:255',
            'pengarang' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|digits:4|integer',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'penerbit_id' => 'nullable|exists:penerbits,id',
        ]);

        $buku->update($request->only([
            'judul', 'pengarang', 'tahun_terbit', 'kategori_id', 'penerbit_id'
        ]));

        return response()->json([
            'message' => 'Data buku diperbarui',
            'data' => $buku
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $buku = Buku::find($id);

        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        $buku->delete();

        return response()->json(['message' => 'Data buku berhasil dihapus']);
    }
}
