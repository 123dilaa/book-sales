<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class GenreController extends Controller
{
    public function index()
    {
        $genres = [
            ['id' => 1, 'name' => 'Fiction', 'description' => 'Cerita fiksi'],
            ['id' => 2, 'name' => 'Non-Fiction', 'description' => 'Kisah nyata'],
            ['id' => 3, 'name' => 'Science', 'description' => 'Ilmu pengetahuan'],
            ['id' => 4, 'name' => 'Fantasy', 'description' => 'Dunia imajinasi'],
            ['id' => 5, 'name' => 'Horror', 'description' => 'Cerita seram'],
        ];

        return response()->json([
            'status' => 'success',
            'data' => $genres
        ]);
    }
}