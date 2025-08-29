<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: http://localhost/MOVIE RECOMEND/login.php");
    exit();
}
?>