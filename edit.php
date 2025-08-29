<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$id = $_GET['id'] ?? 0;

// Fetch movie
$result = $conn->query("SELECT * FROM movies WHERE id=$id");
if ($result->num_rows == 0) {
    die("Movie not found!");
}
$movie = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $runtime = $_POST['runtime'];
    $director = $_POST['director'];
    $music_director = $_POST['music_director'];
    $release_date = $_POST['release_date'];
    $avg_rating = $_POST['avg_rating'];

    // Handle poster update
    $poster = $movie['poster']; 
    if (!empty($_FILES['poster']['name'])) {
        $poster = time() . "_" . basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], "uploads/" . $poster);
    }

    $stmt = $conn->prepare("UPDATE movies SET title=?, runtime=?, director=?, music_director=?, release_date=?, avg_rating=?, poster=? WHERE id=?");
    $stmt->bind_param("sssssssi", $title, $runtime, $director, $music_director, $release_date, $avg_rating, $poster, $id);
    $stmt->execute();

    header("Location: admin page.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Edit Movie</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-2"><label>Title</label><input type="text" name="title" value="<?= $movie['title'] ?>" class="form-control" required></div>
        <div class="mb-2"><label>Runtime</label><input type="text" name="runtime" value="<?= $movie['runtime'] ?>" class="form-control"></div>
        <div class="mb-2"><label>Director</label><input type="text" name="director" value="<?= $movie['director'] ?>" class="form-control"></div>
        <div class="mb-2"><label>Music Director</label><input type="text" name="music_director" value="<?= $movie['music_director'] ?>" class="form-control"></div>
        <div class="mb-2"><label>Release Date</label><input type="date" name="release_date" value="<?= $movie['release_date'] ?>" class="form-control"></div>
        <div class="mb-2"><label>Avg Rating</label><input type="text" name="avg_rating" value="<?= $movie['avg_rating'] ?>" class="form-control"></div>
        <div class="mb-2"><label>Poster</label><br>
            <img src="uploads/<?= $movie['poster'] ?>" height="100"><br>
            <input type="file" name="poster" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="admin page.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
