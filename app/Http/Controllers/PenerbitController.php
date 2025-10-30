<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return response()->json(Penerbit::all());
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
            'nama_penerbit' => 'required|string|max:255'
        ]);

        $penerbit = Penerbit::create([
            'nama_penerbit' => $request->nama_penerbit
        ]);

        return response()->json([
            'message' => 'Penerbit berhasil ditambahkan',
            'data' => $penerbit
        ], 201);
    }

    /**
     * Display the specified resource.
     */
     public function show($id)
    {
        $penerbit = Penerbit::find($id);

        if (!$penerbit) {
            return response()->json(['message' => 'Penerbit tidak ditemukan'], 404);
        }

        return response()->json($penerbit);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penerbit $penerbit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
        $penerbit = Penerbit::find($id);

        if (!$penerbit) {
            return response()->json(['message' => 'Penerbit tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_penerbit' => 'required|string|max:255'
        ]);

        $penerbit->update([
            'nama_penerbit' => $request->nama_penerbit
        ]);

        return response()->json([
            'message' => 'Penerbit berhasil diperbarui',
            'data' => $penerbit
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
      public function destroy($id)
    {
        $penerbit = Penerbit::find($id);

        if (!$penerbit) {
            return response()->json(['message' => 'Penerbit tidak ditemukan'], 404);
        }

        $penerbit->delete();

        return response()->json(['message' => 'Penerbit berhasil dihapus']);
    }
}
