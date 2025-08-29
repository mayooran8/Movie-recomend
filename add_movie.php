<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';



if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $title = $_POST['title'];
    $poster = $_FILES['poster'] ['name'];
    $runtime = $_POST['runtime'];
    $director =$_POST['director'];
    $musicdirector =$_POST['music_director'];
    $releasedate = $_POST['release_date'];
    move_uploaded_file($_FILES['poster'] ['tmp_name'], "uploads/".$poster);
    include
    $conn->query("INSERT INTO movies (title,poster,runtime,director,music_director,release_date) VALUES ('$title', '$poster','$runtime','$director', '$music_director', '$release_date' )");
    header("Location: admin page.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Add Movie</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Add New Movies</h2>
        <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" class="form-control mb-2" placeholder="Movie Title" required>
        <input type="file" name="poster" class="form-control mb-2" required>
        <input type="text" name="runtime" class="form-control mb-2" placeholder="Run Time" >
        <input type="text" name="director" class="form-control mb-2" placeholder="Director Name" >
        <input type="text" name="music_director" class="form-control mb-2" placeholder="Music Director Name" >
        <input type="date" name="release_date" class="form-control mb-2" placeholder="Release Date" >
        <button class="btn btn-primary">Add Movie</button>
    </form>
</div>
</body>
</html>
