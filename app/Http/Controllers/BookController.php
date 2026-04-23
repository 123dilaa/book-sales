<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Routing\Controller;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all(); // 🔥 pakai ini dulu

        return response()->json([
            'status' => 'success',
            'data' => $books
        ]);
    }
}