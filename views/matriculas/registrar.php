<form method="POST" action="controllers/MatriculaController.php">
    <select name="estudiante_id" required>
        <option value="">Selecciona un estudiante</option>
        <?php foreach ($estudiante->listar() as $e): ?>
            <option value="<?= $e['id'] ?>">
                <?= $e['nombre'] ?> <?= $e['apellido'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="curso_id" required>
        <option value="">Selecciona un curso</option>
        <?php foreach ($curso->listar() as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['curso'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Registrar Matrícula</button>
</form>
