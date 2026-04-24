<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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

    // CREATE
    public function store(Request $request)
    {
        $genre = Genre::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $genre
        ]);
    }
}