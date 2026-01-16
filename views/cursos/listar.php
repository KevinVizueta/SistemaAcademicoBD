<?php foreach ($curso->listar() as $c): ?>
    <div class="list-item">
        <div class="list-content">
            <strong><?= $c['curso'] ?></strong><br>
            <span style="color: var(--text-muted);">Docente: <?= $c['docente'] ?></span>
        </div>
        <div class="list-actions">
            <button class="btn-action btn-edit" onclick="abrirModalEditar('curso', <?= $c['id'] ?>, '<?= htmlspecialchars($c['curso']) ?>', '<?= htmlspecialchars($c['descripcion']) ?>', <?= $c['docente_id'] ?>)">Editar</button>
            <form method="POST" action="controllers/CursoController.php" style="display:inline;" onsubmit="return confirm('¿Eliminar este curso?');">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button type="submit" class="btn-action btn-delete">Eliminar</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div id="modal-editar" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Curso</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form id="form-editar" method="POST" action="controllers/CursoController.php" class="modal-form">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id" id="edit-id">
            <input type="text" name="nombre" id="edit-nombre" placeholder="Nombre del curso" required>
            <input type="text" name="descripcion" id="edit-descripcion" placeholder="Descripción" required>
            <select name="docente_id" id="edit-docente_id" required>
                <option value="">Selecciona un docente</option>
                <?php foreach ($docente->listar() as $d): ?>
                    <option value="<?= $d['id'] ?>">
                        <?= $d['nombre'] ?> <?= $d['apellido'] ?>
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
function abrirModalEditar(tipo, id, nombre, descripcion, docente_id) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nombre').value = nombre;
    if (descripcion) {
        document.getElementById('edit-descripcion').value = descripcion;
    }
    if (docente_id) {
        document.getElementById('edit-docente_id').value = docente_id;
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
