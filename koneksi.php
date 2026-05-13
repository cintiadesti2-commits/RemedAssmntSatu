
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "smarttraffic_cam";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>