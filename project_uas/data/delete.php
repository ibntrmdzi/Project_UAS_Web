<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit;
}

include '../config/database.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
header("Location: ../index.php?page=mahasiswa");
exit;
