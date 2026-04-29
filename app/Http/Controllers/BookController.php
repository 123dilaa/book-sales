<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // ADMIN: READ ALL
    public function index()
    {
        return response()->json(
            Book::with(['author', 'genre'])->get()
        );
    }

    // CUSTOMER: SHOW
    public function show($id)
    {
        $data = Book::with(['author', 'genre'])->find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    // CUSTOMER: CREATE
    public function store(Request $request)
    {
        $book = Book::create($request->all());
        return response()->json($book);
    }

    // CUSTOMER: UPDATE
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $book->update($request->all());
        return response()->json($book);
    }

    // ADMIN: DELETE
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $book->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
