<?php
session_start();
require_once "../config/database.php";
require_once "../models/Usuario.php";

$db = new Database();
$conn = $db->conectar();
$usuario = new Usuario($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    
    if (empty($email) || empty($contraseña)) {
        header("Location: ../login.php?error=campos");
        exit;
    }
    
    $usuarioEncontrado = $usuario->obtenerPorEmail($email);
    
    if ($usuarioEncontrado && $usuario->verificarContraseña($contraseña, $usuarioEncontrado['contraseña'])) {
        $_SESSION['usuario_id'] = $usuarioEncontrado['id'];
        $_SESSION['usuario_nombre'] = $usuarioEncontrado['nombre'];
        $_SESSION['usuario_email'] = $usuarioEncontrado['email'];
        header("Location: ../index.php?tab=estudiantes");
        exit;
    } else {
        header("Location: ../login.php?error=credenciales");
        exit;
    }
}

header("Location: ../login.php");
?>
