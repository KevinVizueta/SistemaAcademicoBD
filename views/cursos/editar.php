<?php
// Obtener ID del curso
$id = isset($_GET['id']) ? $_GET['id'] : null;
$datosCurso = null;

if ($id) {
    $datosCurso = $curso->obtenerPorId($id);
}

if ($datosCurso):
?>
    <form method="POST" action="controllers/CursoController.php">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= $datosCurso['id'] ?>">
        <input type="text" name="nombre" placeholder="Nombre del curso" value="<?= $datosCurso['nombre'] ?>" required>
        <input type="text" name="descripcion" placeholder="Descripción" value="<?= $datosCurso['descripcion'] ?>" required>
        <select name="docente_id" required>
            <option value="">Selecciona un docente</option>
            <?php foreach ($docente->listar() as $d): ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] == $datosCurso['docente_id'] ? 'selected' : '' ?>>
                    <?= $d['nombre'] ?> <?= $d['apellido'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Actualizar Curso</button>
    </form>
<?php endif; ?>
