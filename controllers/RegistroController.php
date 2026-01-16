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
        header("Location: ../registro.php?error=campos");
        exit;
    }
    
    if (strlen($contraseña) < 6) {
        header("Location: ../registro.php?error=campos");
        exit;
    }
    
    // Verificar si el email ya existe
    if ($usuario->obtenerPorEmail($email)) {
        header("Location: ../registro.php?error=email_existe");
        exit;
    }
    
    // Usar el email como nombre (parte antes del @)
    $nombre = explode('@', $email)[0];
    
    if ($usuario->registrar($nombre, $email, $contraseña)) {
        $_SESSION['exito'] = 'Cuenta creada exitosamente. Por favor inicia sesión.';
        header("Location: ../login.php");
        exit;
    } else {
        header("Location: ../registro.php?error=campos");
        exit;
    }
}

header("Location: ../registro.php");
?>
