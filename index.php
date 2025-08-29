<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Movie Recommendation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .nav-bar {
            margin-bottom: 30px;
        }
        
        .page-title {
            text-align: center;
            margin: 25px 0;
            font-weight: 600;
            color: #2c3e50;
            position: relative;
        }
        
        .page-title:after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, #3498db, #2c3e50);
            margin: 10px auto;
        }
        
        .movie-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        
        .movie-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-img-container {
            height: 380px;
            overflow: hidden;
        }
        
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .movie-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 20px;
        }
        
        .card-title {
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 12px;
            color: #2c3e50;
            height: 60px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .rating-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        
        .avg-rating {
            font-weight: 600;
            color: #e74c3c;
            background: rgba(231, 76, 60, 0.1);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .rating-form {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
        }
        
        .form-select {
            border-radius: 20px;
            padding: 8px 15px;
            border: 1px solid #ddd;
            font-size: 0.9rem;
        }
        
        .btn-rate {
            background: linear-gradient(to right, #3498db, #2c3e50);
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-rate:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .footer {
            margin-top: 50px;
        }
        
        @media (max-width: 768px) {
            .card-img-container {
                height: 320px;
            }
        }
    </style>
</head>

<body class="bg-light">

<div class="nav-bar">
     <?php include 'header.html'; ?>
</div>

<div class="container mt-4">
    <h1 class="page-title">Top Rated Movies</h1>
   
    <div class="row">
        <?php
        $result = $conn->query("SELECT * FROM movies ORDER BY avg_rating DESC");
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='col-md-4 mb-4'>
                <div class='movie-card card shadow'>
                    <div class='card-img-container'>
                        <img src='uploads/{$row['poster']}' class='card-img-top' alt='{$row['title']}'>
                    </div>
                    <div class='card-body text-center'>
                        <h5 class='card-title'>{$row['title']}</h5> 
                        <h6 class='card-text'>Run Time:  {$row['runtime']}</h6>
                        <h6 class='card-text'>Director:  {$row['director']}</h6>
                        <h6 class='card-text'>Music Director:  {$row['music_director']}</h6>
                        <h6 class='card-text'>Release Date:  {$row['release_date']}</h6>
                        <div class='rating-container'>
                            <span class='avg-rating'><i class='fas fa-star me-1'></i> {$row['avg_rating']}/5</span>
                        </div>
                        <div class='rating-form'>
                            <form method='POST' action='rate.php'>
                                <input type='hidden' name='movie_id' value='{$row['id']}'>
                                <div class='input-group'>
                                    <select name='rating' class='form-select'>
                                        <option value='1'>1 ★</option>
                                        <option value='2'>2 ★★</option>
                                        <option value='3'>3 ★★★</option>
                                        <option value='4'>4 ★★★★</option>
                                        <option value='5'>5 ★★★★★</option>
                                    </select>
                                    <button type='submit' class='btn btn-rate btn-sm'>Rate</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            ";
        }
        ?>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>