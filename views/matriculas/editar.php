<?php
// Obtener ID de la matrícula
$id = isset($_GET['id']) ? $_GET['id'] : null;
$datosMatricula = null;

if ($id) {
    $datosMatricula = $matricula->obtenerPorId($id);
}

if ($datosMatricula):
?>
    <form method="POST" action="controllers/MatriculaController.php">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= $datosMatricula['id'] ?>">
        
        <select name="estudiante_id" required>
            <option value="">Selecciona un estudiante</option>
            <?php foreach ($estudiante->listar() as $e): ?>
                <option value="<?= $e['id'] ?>" <?= $e['id'] == $datosMatricula['estudiante_id'] ? 'selected' : '' ?>>
                    <?= $e['nombre'] ?> <?= $e['apellido'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="curso_id" required>
            <option value="">Selecciona un curso</option>
            <?php foreach ($curso->listar() as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $datosMatricula['curso_id'] ? 'selected' : '' ?>>
                    <?= $c['curso'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Actualizar Matrícula</button>
    </form>
<?php endif; ?>
