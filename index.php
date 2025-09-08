<?php 

const APP_NAME = "Movie Collection Tracker";
$name = 'John';

echo "Welcome to " . APP_NAME . ", created by {$name}!<br/><br/>";

// movie collection

$movies = [
    "Movie_1" => [
        "title" => "Harry Potter",
        "rating" => 9.6,
        "genre" => "Fantasy"
    ],
    "Movie_2" => [
        "title" => "Avengers Endgame",
        "rating" => 9.3,
        "genre" => "Sci-fi"
    ],
    "Movie_3" => [
        "title" => "Doctor Strange",
        "rating" => 9.1,
        "genre" => "Comedy"
    ]
];

print_r($movies);

// accessing and displaying of data

// displaying the genre of the second movie
echo "<br/><br/>The genre of the movie {$movies["Movie_2"]["title"]} is {$movies["Movie_2"]["genre"]}";

// displaying the rating of the first movie
echo "<br/>The rating of the movie {$movies["Movie_1"]["title"]} is {$movies["Movie_1"]["rating"]}<br/><br/>";

// MODIFYING THE COLLECTION

$movies["Movie_4"]["title"] = "Avengers Infinity War";
$movies["Movie_4"]["rating"] = 8.2;
$movies["Movie_4"]["genre"] = "Sci-fi";

// deleting the last movie from the movies array

unset($movies["Movie_4"]);
print_r($movies);
echo '<br/><br/>';

$movies["Movie_1"]["rating"] = (int) $movies["Movie_1"]["rating"];
$movies["Movie_2"]["rating"] = (int) $movies["Movie_2"]["rating"];
$movies["Movie_3"]["rating"] = (int) $movies["Movie_3"]["rating"];

// displaying movies with their star ratings

echo "Movie: {$movies["Movie_1"]["title"]} | Ratings: {$movies["Movie_1"]["rating"]}<br/>";
echo "Movie: {$movies["Movie_2"]["title"]} | Ratings: {$movies["Movie_2"]["rating"]}<br/>";
echo "Movie: {$movies["Movie_3"]["title"]} | Ratings: {$movies["Movie_3"]["rating"]}<br/>";

// string handling using heredoc and nowdoc

// heredoc
$watchlist = <<<WATCHLIST
<br/>Movie: {$movies["Movie_1"]["title"]} | Ratings: {$movies["Movie_1"]["rating"]} | Genre: {$movies["Movie_1"]["genre"]}
Movie: {$movies["Movie_2"]["title"]} | Ratings: {$movies["Movie_2"]["rating"]} | Genre: {$movies["Movie_2"]["genre"]}
Movie: {$movies["Movie_3"]["title"]} | Ratings: {$movies["Movie_3"]["rating"]} | Genre: {$movies["Movie_3"]["genre"]}
WATCHLIST;

echo nl2br($watchlist);

// nowdoc
$watchlist = <<<'WATCHLIST'
<br/><br/>Movie: {$movies["Movie_1"]["title"]} | Ratings: {$movies["Movie_1"]["rating"]} | Genre: {$movies["Movie_1"]["genre"]}
Movie: {$movies["Movie_2"]["title"]} | Ratings: {$movies["Movie_2"]["rating"]} | Genre: {$movies["Movie_2"]["genre"]}
Movie: {$movies["Movie_3"]["title"]} | Ratings: {$movies["Movie_3"]["rating"]} | Genre: {$movies["Movie_3"]["genre"]}<br/><br/>
WATCHLIST;

echo nl2br($watchlist);

// Array functions

echo "There are currently " . count($movies) . " movies";

echo '<br/><br/>' . array_key_exists("genre", $movies["Movie_1"]);