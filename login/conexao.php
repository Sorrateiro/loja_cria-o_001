<?php
$servername = "localhost";
$username = "root"; // ajuste conforme seu ambiente
$password = "";
$dbname = "comida_italiana";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
