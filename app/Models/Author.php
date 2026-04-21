<?php

class Author
{
    private $authors = [
        [
            "id" => 1,
            "name" => "Andrea Hirata",
            "country" => "Indonesia"
        ],
        [
            "id" => 2,
            "name" => "Tere Liye",
            "country" => "Indonesia"
        ],
        [
            "id" => 3,
            "name" => "J.K. Rowling",
            "country" => "United Kingdom"
        ],
        [
            "id" => 4,
            "name" => "Stephen King",
            "country" => "United States"
        ],
        [
            "id" => 5,
            "name" => "Agatha Christie",
            "country" => "United Kingdom"
        ]
    ];

    public function getAllAuthors()
    {
        return $this->authors;
    }
}