<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>SaMy Integral · Registrar paciente</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="topbar">
    <span class="marca">SaMy Integral</span>
    <span class="subtitulo">Sistema de gestión de pacientes</span>
  </div>

  <div class="contenedor">
    <nav class="nav-tabs">
      <a href="index.php" class="activo">Registrar</a>
      <a href="listar.php">Ver pacientes</a>
    </nav>

    <div class="eyebrow">Nuevo ingreso</div>
    <h1>Registrar paciente</h1>
    <p class="descripcion">Completa los datos del paciente para agregarlo a la base de datos del hospital.</p>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ok'): ?>
      <div class="aviso">Paciente registrado correctamente.</div>
    <?php endif; ?>

    <div class="tarjeta">
      <form action="guardar.php" method="POST">
        <div class="rejilla">

          <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" maxlength="80" required>
          </div>

          <div class="campo">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" maxlength="80" required>
          </div>

          <div class="campo">
            <label for="edad">Edad</label>
            <input type="number" id="edad" name="edad" min="0" max="120" required>
          </div>

          <div class="campo">
            <label for="sexo">Sexo</label>
            <select id="sexo" name="sexo" required>
              <option value="" disabled selected>Selecciona una opción</option>
              <option value="Masculino">Masculino</option>
              <option value="Femenino">Femenino</option>
              <option value="Otro">Otro</option>
            </select>
          </div>

          <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="20">
          </div>

          <div class="campo">
            <label for="fecha_ingreso">Fecha de ingreso</label>
            <input type="date" id="fecha_ingreso" name="fecha_ingreso" required>
          </div>

          <div class="campo ancho">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="120">
          </div>

          <div class="campo ancho">
            <label for="diagnostico">Diagnóstico</label>
            <input type="text" id="diagnostico" name="diagnostico" maxlength="120">
          </div>

        </div>

        <div class="acciones">
          <button type="submit" class="boton boton-primario">Guardar paciente</button>
          <a href="listar.php" class="boton boton-secundario">Ver todos los pacientes</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
