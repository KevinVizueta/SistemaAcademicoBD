<?php
class Matricula {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function registrar($estudiante_id, $curso_id) {
        $sql = "INSERT INTO matriculas VALUES (NULL, ?, ?, CURDATE())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$estudiante_id, $curso_id]);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM matriculas WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizar($id, $estudiante_id, $curso_id) {
        $sql = "UPDATE matriculas SET estudiante_id = ?, curso_id = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$estudiante_id, $curso_id, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM matriculas WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function listar() {
        $sql = "SELECT matriculas.id,
                       matriculas.estudiante_id,
                       matriculas.curso_id,
                       estudiantes.nombre AS estudiante,
                       cursos.nombre AS curso
                FROM matriculas
                INNER JOIN estudiantes ON matriculas.estudiante_id = estudiantes.id
                INNER JOIN cursos ON matriculas.curso_id = cursos.id";
        return $this->db->query($sql);
    }
}
?>
