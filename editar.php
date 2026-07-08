<?php
require 'config.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM pacientes WHERE id_paciente = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: listar.php");
    exit;
}

$paciente = $resultado->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>SaMy Integral · Editar paciente</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="topbar">
    <span class="marca">SaMy Integral</span>
    <span class="subtitulo">Sistema de gestión de pacientes</span>
  </div>

  <div class="contenedor">
    <nav class="nav-tabs">
      <a href="index.php">Registrar</a>
      <a href="listar.php" class="activo">Ver pacientes</a>
    </nav>

    <div class="eyebrow">Editar registro #<?= $paciente['id_paciente'] ?></div>
    <h1>Modificar datos del paciente</h1>
    <p class="descripcion">Actualiza los campos necesarios y guarda los cambios.</p>

    <div class="tarjeta">
      <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_paciente" value="<?= $paciente['id_paciente'] ?>">

        <div class="rejilla">

          <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" maxlength="80" value="<?= htmlspecialchars($paciente['nombre']) ?>" required>
          </div>

          <div class="campo">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" maxlength="80" value="<?= htmlspecialchars($paciente['apellido']) ?>" required>
          </div>

          <div class="campo">
            <label for="edad">Edad</label>
            <input type="number" id="edad" name="edad" min="0" max="120" value="<?= htmlspecialchars($paciente['edad']) ?>" required>
          </div>

          <div class="campo">
            <label for="sexo">Sexo</label>
            <select id="sexo" name="sexo" required>
              <?php foreach (['Masculino', 'Femenino', 'Otro'] as $opcion): ?>
                <option value="<?= $opcion ?>" <?= $paciente['sexo'] === $opcion ? 'selected' : '' ?>><?= $opcion ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="20" value="<?= htmlspecialchars($paciente['telefono']) ?>">
          </div>

          <div class="campo">
            <label for="fecha_ingreso">Fecha de ingreso</label>
            <input type="date" id="fecha_ingreso" name="fecha_ingreso" value="<?= htmlspecialchars($paciente['fecha_ingreso']) ?>" required>
          </div>

          <div class="campo ancho">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="120" value="<?= htmlspecialchars($paciente['direccion']) ?>">
          </div>

          <div class="campo ancho">
            <label for="diagnostico">Diagnóstico</label>
            <input type="text" id="diagnostico" name="diagnostico" maxlength="120" value="<?= htmlspecialchars($paciente['diagnostico']) ?>">
          </div>

        </div>

        <div class="acciones">
          <button type="submit" class="boton boton-primario">Guardar cambios</button>
          <a href="listar.php" class="boton boton-secundario">Cancelar</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>
