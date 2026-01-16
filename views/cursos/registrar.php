<form method="POST" action="controllers/CursoController.php">
    <input type="text" name="nombre" placeholder="Nombre del curso" required>
    <input type="text" name="descripcion" placeholder="Descripción" required>
    <select name="docente_id" required>
        <option value="">Selecciona un docente</option>
        <?php foreach ($docente->listar() as $d): ?>
            <option value="<?= $d['id'] ?>">
                <?= $d['nombre'] ?> <?= $d['apellido'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Registrar Curso</button>
</form>
