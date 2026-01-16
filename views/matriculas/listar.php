<?php foreach ($matricula->listar() as $m): ?>
    <div class="list-item">
        <div class="list-content">
            <strong><?= $m['estudiante'] ?></strong><br>
            <span style="color: var(--text-muted);">Curso: <?= $m['curso'] ?></span>
        </div>
        <div class="list-actions">
            <button class="btn-action btn-edit" onclick="abrirModalEditar('matricula', <?= $m['id'] ?>, <?= $m['estudiante_id'] ?>, <?= $m['curso_id'] ?>)">Editar</button>
            <form method="POST" action="controllers/MatriculaController.php" style="display:inline;" onsubmit="return confirm('¿Eliminar esta matrícula?');">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <button type="submit" class="btn-action btn-delete">Eliminar</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div id="modal-editar" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Matrícula</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form id="form-editar" method="POST" action="controllers/MatriculaController.php" class="modal-form">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id" id="edit-id">
            
            <select name="estudiante_id" id="edit-estudiante_id" required>
                <option value="">Selecciona un estudiante</option>
                <?php foreach ($estudiante->listar() as $e): ?>
                    <option value="<?= $e['id'] ?>">
                        <?= $e['nombre'] ?> <?= $e['apellido'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="curso_id" id="edit-curso_id" required>
                <option value="">Selecciona un curso</option>
                <?php foreach ($curso->listar() as $c): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= $c['curso'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="modal-buttons">
                <button type="submit" class="btn-guardar">Guardar</button>
                <button type="button" class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalEditar(tipo, id, estudiante_id, curso_id) {
    document.getElementById('edit-id').value = id;
    if (estudiante_id) {
        document.getElementById('edit-estudiante_id').value = estudiante_id;
    }
    if (curso_id) {
        document.getElementById('edit-curso_id').value = curso_id;
    }
    document.getElementById('modal-editar').classList.add('active');
}

function cerrarModal() {
    document.getElementById('modal-editar').classList.remove('active');
}

window.onclick = function(event) {
    var modal = document.getElementById('modal-editar');
    if (event.target == modal) {
        modal.classList.remove('active');
    }
}
</script>
