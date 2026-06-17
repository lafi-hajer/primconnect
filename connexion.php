<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "ecole";

// Connexion à MySQL
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Erreur de connexion:" . mysqli_connect_error());
}
// Sélection de la base
mysqli_select_db($conn, $database);
