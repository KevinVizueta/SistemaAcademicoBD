<?php
// Obtener ID del estudiante
$id = isset($_GET['id']) ? $_GET['id'] : null;
$datosEstudiante = null;

if ($id) {
    $datosEstudiante = $estudiante->obtenerPorId($id);
}

if ($datosEstudiante):
?>
    <form method="POST" action="controllers/EstudianteController.php">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= $datosEstudiante['id'] ?>">
        <input type="text" name="nombre" placeholder="Nombre" value="<?= $datosEstudiante['nombre'] ?>" required>
        <input type="text" name="apellido" placeholder="Apellido" value="<?= $datosEstudiante['apellido'] ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= $datosEstudiante['email'] ?>" required>
        <button type="submit">Actualizar Estudiante</button>
    </form>
<?php endif; ?>
