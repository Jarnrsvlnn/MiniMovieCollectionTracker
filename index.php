<?php 

const APP_NAME = "Movie Collection Tracker";
$name = 'John';

echo "Welcome to Movie Collection Tracker, created by {$name}!<br/><br/>";

$movies = [
    "Movie 1" => [
        "title" => "Harry Potter",
        "rating" => 9.6,
        "genre" => "Fantasy"
    ],
    "Movie 2" => [
        "title" => "Avengers Endgame",
        "rating" => 9.3,
        "genre" => "Sci-fi"
    ],
    "Movie 3" => [
        "title" => "Doctor Strange",
        "rating" => 9.1,
        "genre" => "Comedy"
    ]
];

print_r($movies);