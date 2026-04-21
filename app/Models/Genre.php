<?php

class Genre
{
    private $genres = [
        [
            "id" => 1,
            "name" => "Fiction",
            "description" => "Cerita fiksi atau khayalan"
        ],
        [
            "id" => 2,
            "name" => "Non-Fiction",
            "description" => "Berdasarkan kisah nyata"
        ],
        [
            "id" => 3,
            "name" => "Science",
            "description" => "Berhubungan dengan ilmu pengetahuan"
        ],
        [
            "id" => 4,
            "name" => "Fantasy",
            "description" => "Dunia imajinasi dan sihir"
        ],
        [
            "id" => 5,
            "name" => "Horror",
            "description" => "Cerita menegangkan dan menyeramkan"
        ]
    ];

    public function getAllGenres()
    {
        return $this->genres;
    }
}