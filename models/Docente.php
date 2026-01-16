<?php
class Docente {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function registrar($nombre, $apellido, $email, $especialidad) {
        $sql = "INSERT INTO docentes VALUES (NULL, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $email, $especialidad]);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM docentes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizar($id, $nombre, $apellido, $email, $especialidad) {
        $sql = "UPDATE docentes SET nombre = ?, apellido = ?, email = ?, especialidad = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $email, $especialidad, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM docentes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function listar() {
        return $this->db->query("SELECT * FROM docentes");
    }
}
?>
