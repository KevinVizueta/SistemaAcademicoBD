<?php
// Obtener ID del docente
$id = isset($_GET['id']) ? $_GET['id'] : null;
$datosDocente = null;

if ($id) {
    $datosDocente = $docente->obtenerPorId($id);
}

if ($datosDocente):
?>
    <form method="POST" action="controllers/DocenteController.php">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= $datosDocente['id'] ?>">
        <input type="text" name="nombre" placeholder="Nombre" value="<?= $datosDocente['nombre'] ?>" required>
        <input type="text" name="apellido" placeholder="Apellido" value="<?= $datosDocente['apellido'] ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= $datosDocente['email'] ?>" required>
        <input type="text" name="especialidad" placeholder="Especialidad" value="<?= $datosDocente['especialidad'] ?>" required>
        <button type="submit">Actualizar Docente</button>
    </form>
<?php endif; ?>
