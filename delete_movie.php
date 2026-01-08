<?php
require('../includes/db.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Get image to delete file
    $res = $conn->query("SELECT poster FROM movies WHERE movie_id='$id'");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $file = "../assets/uploads/movies/" . $row['poster'];
        if (file_exists($file) && $row['poster'] !== 'default_movie.jpg') {
            unlink($file);
        }
    }
    
    $conn->query("DELETE FROM movies WHERE movie_id='$id'");
}
header("Location: dashboard.php");
?>
