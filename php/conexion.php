<?php
$conn = new mysqli("localhost", "root", "", "mayan_fitness");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>