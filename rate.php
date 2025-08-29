<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $movie_id = $_POST['movie_id'];
    $rating = $_POST['rating'];

    // Insert new rating
    $stmt = $conn->prepare("INSERT INTO ratings (movie_id, rating) VALUES (?, ?)");
    $stmt->bind_param("ii", $movie_id, $rating);
    $stmt->execute();

    // Recalculate total sum of ratings for this movie
    $sum = $conn->query("SELECT SUM(rating) as total FROM ratings WHERE movie_id=$movie_id")->fetch_assoc()['total'];

    // Update movies table with total rating score
    $stmt = $conn->prepare("UPDATE movies SET avg_rating=? WHERE id=?");
    $stmt->bind_param("ii", $sum, $movie_id);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>
