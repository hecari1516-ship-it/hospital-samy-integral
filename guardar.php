<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre        = trim($_POST['nombre']);
    $apellido      = trim($_POST['apellido']);
    $edad          = (int) $_POST['edad'];
    $sexo          = $_POST['sexo'];
    $telefono      = trim($_POST['telefono']);
    $direccion     = trim($_POST['direccion']);
    $diagnostico   = trim($_POST['diagnostico']);
    $fecha_ingreso = $_POST['fecha_ingreso'];

    $stmt = $conn->prepare(
        "INSERT INTO pacientes (nombre, apellido, edad, sexo, telefono, direccion, diagnostico, fecha_ingreso)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssisssss",
        $nombre, $apellido, $edad, $sexo, $telefono, $direccion, $diagnostico, $fecha_ingreso
    );

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: index.php?msg=ok");
    exit;
}
?>
