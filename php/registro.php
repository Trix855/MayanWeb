<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = $_POST['password'];

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insertar en BD
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $passwordHash);

if ($stmt->execute()) {
    echo "<script>alert('Registro exitoso'); window.location='../index.php';</script>";
} else {
    echo "<script>alert('Error: el correo ya existe'); window.location='../index.php';</script>";
}
?>