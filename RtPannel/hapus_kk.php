<?php
session_start();
require_once '../db.php';

// Check if user is logged in and is RT
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'rt') {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$conn->query("DELETE FROM keluarga WHERE id = $id");
header("Location: kk.php");
?>
