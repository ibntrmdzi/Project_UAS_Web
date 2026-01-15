<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "project_uas";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal");
}
