<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Routing\Controller;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();

        return response()->json([
            'status' => 'success',
            'data' => $authors
        ]);
    }
}