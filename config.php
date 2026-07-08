<?php
// ============================================
// Conexión a la base de datos hospital_db
// ============================================

$host = 'localhost';
$usuario = 'root';
$password = '';       // XAMPP por defecto no tiene contraseña
$basedatos = 'hospital_db';

$conn = new mysqli($host, $usuario, $password, $basedatos);

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
