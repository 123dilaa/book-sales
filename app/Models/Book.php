<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Author; 

class Book extends Model
{
    protected $fillable = ['title', 'author_id', 'genre', 'price'];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}