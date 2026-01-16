<?php
class Estudiante {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function registrar($nombre, $apellido, $email) {
        $sql = "INSERT INTO estudiantes VALUES (NULL, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $email]);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM estudiantes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizar($id, $nombre, $apellido, $email) {
        $sql = "UPDATE estudiantes SET nombre = ?, apellido = ?, email = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $email, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM estudiantes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function listar() {
        return $this->db->query("SELECT * FROM estudiantes");
    }
}
?>
