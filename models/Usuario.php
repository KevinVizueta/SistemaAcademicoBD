<?php
class Usuario {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function registrar($nombre, $email, $contraseña) {
        $sql = "INSERT INTO usuarios VALUES (NULL, ?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        $contraseña_hash = password_hash($contraseña, PASSWORD_BCRYPT);
        return $stmt->execute([$nombre, $email, $contraseña_hash]);
    }

    public function obtenerPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function verificarContraseña($contraseña, $hash) {
        return password_verify($contraseña, $hash);
    }
}
?>
