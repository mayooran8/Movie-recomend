<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>

<!DOCTYPE html>
<html>
     <head>
        <title> Admin_Dashboard</title>
        <meta name = "viewport" content="width = device-width, initial-scale=1">
        <!--Bootstrap css-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <!---Custom css-->
        <!--<link rel="stylesheet" href="styles/style_login.css">-->
     </head>
     <body>
        <div class="nav-bar">
     <?php include 'header.html'; ?>
</div>

     <div class="container mt-4">
    <h2>Welcome, Admin</h2>
    <a href="add_movie.php" class="btn btn-success mb-3">➕ Add New Movie</a>
    <a href="logout.php" class="btn btn-danger mb-3 float-end">Logout</a>
<form method="get" class="mb-3">
    <input type="text" name="search" placeholder="Search movies..." 
           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
           class="form-control w-50 d-inline">
    <button type="submit" class="btn btn-primary">Search</button>
</form>


    <table class="table table-bordered">
        <tr><th>Poster</th><th>Title</th><th>Run Time</th><th>Director</th><th>Music Director</th><th>Release Date</th><th>Avg Rating</th><th>Action</th></tr>
        <?php
        $search = $_GET['search'] ?? '';
        if ($search) {
        $stmt = $conn->prepare("SELECT * FROM movies WHERE title LIKE ? OR director LIKE ? OR music_director LIKE ?");
        $searchParam = "%" . $search . "%";
        $stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
        $stmt->execute();
        $movies = $stmt->get_result();
        } else {
        $movies = $conn->query("SELECT * FROM movies");
    }


       
        while ($row = $movies->fetch_assoc()) {
            echo "<tr>
                <td><img src='uploads/{$row['poster']}' height='100'></td>
                <td>{$row['title']}</td>
                <td>{$row['runtime']}</td>
                <td>{$row['director']}</td>
                <td>{$row['music_director']}</td>
                <td>{$row['release_date']}</td>
                <td>{$row['avg_rating']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                     <a href='delete.php?id={$row['id']}' 
               class='btn btn-danger btn-sm' 
               onclick=\"return confirm('Are you sure you want to delete this movie?');\">
               Delete
            </a>
                    
                </td>
            </tr>";
        }
        ?>
    </table>
</div>
     </body>
</html>