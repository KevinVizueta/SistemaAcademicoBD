<?php
class Curso {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function registrar($nombre, $descripcion, $docente_id) {
        $sql = "INSERT INTO cursos VALUES (NULL, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $descripcion, $docente_id]);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM cursos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizar($id, $nombre, $descripcion, $docente_id) {
        $sql = "UPDATE cursos SET nombre = ?, descripcion = ?, docente_id = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $descripcion, $docente_id, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM cursos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function listar() {
        $sql = "SELECT cursos.id,
                       cursos.nombre AS curso,
                       cursos.descripcion,
                       cursos.docente_id,
                       docentes.nombre AS docente
                FROM cursos
                INNER JOIN docentes ON cursos.docente_id = docentes.id";
        return $this->db->query($sql);
    }
}
?>
