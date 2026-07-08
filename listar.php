<?php
require 'config.php';

$resultado = $conn->query("SELECT * FROM pacientes ORDER BY id_paciente DESC");
$total = $resultado->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>SaMy Integral · Pacientes</title>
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

    <div class="eyebrow">Registros</div>
    <h1>Pacientes registrados</h1>
    <p class="descripcion">Consulta, edita o elimina los registros almacenados en la base de datos.</p>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'actualizado'): ?>
      <div class="aviso">Paciente actualizado correctamente.</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
      <div class="aviso peligro">Paciente eliminado.</div>
    <?php endif; ?>

    <p class="contador"><?= $total ?> paciente<?= $total === 1 ? '' : 's' ?> en total</p>

    <div class="tabla-envoltorio">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Sexo</th>
            <th>Teléfono</th>
            <th>Diagnóstico</th>
            <th>Ingreso</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if ($total === 0): ?>
            <tr><td colspan="8" class="vacio">Todavía no hay pacientes registrados.</td></tr>
          <?php else: ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
              <tr>
                <td>#<?= $fila['id_paciente'] ?></td>
                <td><?= htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']) ?></td>
                <td><?= htmlspecialchars($fila['edad']) ?></td>
                <td><?= htmlspecialchars($fila['sexo']) ?></td>
                <td><?= htmlspecialchars($fila['telefono']) ?></td>
                <td><span class="etiqueta-diagnostico"><?= htmlspecialchars($fila['diagnostico'] ?: '—') ?></span></td>
                <td><?= htmlspecialchars($fila['fecha_ingreso']) ?></td>
                <td>
                  <div class="fila-acciones">
                    <a class="mini-boton mini-editar" href="editar.php?id=<?= $fila['id_paciente'] ?>">Editar</a>
                    <form action="eliminar.php" method="POST" onsubmit="return confirm('¿Eliminar este paciente? Esta acción no se puede deshacer.');" style="margin:0;">
                      <input type="hidden" name="id_paciente" value="<?= $fila['id_paciente'] ?>">
                      <button type="submit" class="mini-boton mini-eliminar">Eliminar</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>
