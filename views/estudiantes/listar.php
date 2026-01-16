<?php foreach ($estudiante->listar() as $e): ?>
    <div class="list-item">
        <div class="list-content">
            <strong><?= $e['nombre'] ?> <?= $e['apellido'] ?></strong><br>
            <span style="color: var(--text-muted);"><?= $e['email'] ?></span>
        </div>
        <div class="list-actions">
            <button class="btn-action btn-edit" onclick="abrirModalEditar('estudiante', <?= $e['id'] ?>, '<?= htmlspecialchars($e['nombre']) ?>', '<?= htmlspecialchars($e['apellido']) ?>', '<?= htmlspecialchars($e['email']) ?>')">Editar</button>
            <form method="POST" action="controllers/EstudianteController.php" style="display:inline;" onsubmit="return confirm('¿Eliminar este estudiante?');">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $e['id'] ?>">
                <button type="submit" class="btn-action btn-delete">Eliminar</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div id="modal-editar" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Estudiante</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form id="form-editar" method="POST" action="controllers/EstudianteController.php" class="modal-form">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id" id="edit-id">
            <input type="text" name="nombre" id="edit-nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" id="edit-apellido" placeholder="Apellido" required>
            <input type="email" name="email" id="edit-email" placeholder="Email" required>
            <div class="modal-buttons">
                <button type="submit" class="btn-guardar">Guardar</button>
                <button type="button" class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalEditar(tipo, id, nombre, apellido, email) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nombre').value = nombre;
    document.getElementById('edit-apellido').value = apellido;
    document.getElementById('edit-email').value = email;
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
