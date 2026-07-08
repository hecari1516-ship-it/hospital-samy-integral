<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id            = (int) $_POST['id_paciente'];
    $nombre        = trim($_POST['nombre']);
    $apellido      = trim($_POST['apellido']);
    $edad          = (int) $_POST['edad'];
    $sexo          = $_POST['sexo'];
    $telefono      = trim($_POST['telefono']);
    $direccion     = trim($_POST['direccion']);
    $diagnostico   = trim($_POST['diagnostico']);
    $fecha_ingreso = $_POST['fecha_ingreso'];

    $stmt = $conn->prepare(
        "UPDATE pacientes
         SET nombre = ?, apellido = ?, edad = ?, sexo = ?, telefono = ?, direccion = ?, diagnostico = ?, fecha_ingreso = ?
         WHERE id_paciente = ?"
    );

    $stmt->bind_param(
        "ssisssssi",
        $nombre, $apellido, $edad, $sexo, $telefono, $direccion, $diagnostico, $fecha_ingreso, $id
    );

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: listar.php?msg=actualizado");
    exit;
}
?>
