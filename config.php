<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$host = "sql103.infinityfree.com";
$user = "if0_41709421";
$pass = "gETfz7OgM33";
$db   = "if0_41709421_crud2a";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>