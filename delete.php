<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM movies WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin page.php");
exit();
?>
