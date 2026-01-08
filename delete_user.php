<?php
require('../includes/db.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

if (isset($_GET['id'])) {
    $id = test_input($_GET['id']);
    $conn->query("DELETE FROM users WHERE user_id='$id'");
}
header("Location: dashboard.php");
?>
