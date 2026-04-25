<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    // READ ALL
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Genre::all()
        ]);
    }

    // SHOW (by ID)
    public function show($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status' => 'error',
                'message' => 'Genre tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $genre
        ]);
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required'
        ]);

        $genre = Genre::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $genre
        ], 201);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status' => 'error',
                'message' => 'Genre tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'name' => 'required',
            'description' => 'required'
        ]);

        $genre->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $genre
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status' => 'error',
                'message' => 'Genre tidak ditemukan'
            ], 404);
        }

        $genre->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Genre berhasil dihapus'
        ]);
    }
}