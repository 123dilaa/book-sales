<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AuthorController extends Controller
{
    //   READ ALL
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Author::all()
        ]);
    }

    //   CREATE
    public function store(Request $request)
    {
        $author = Author::create([
            'name' => $request->name
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $author
        ]);
    }
}