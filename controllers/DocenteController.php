<?php
require_once "../config/database.php";
require_once "../models/Docente.php";

$db = new Database();
$conn = $db->conectar();
$docente = new Docente($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        if (!empty($_POST['id']) && !empty($_POST['nombre']) && !empty($_POST['apellido'])) {
            $docente->actualizar(
                $_POST['id'],
                $_POST['nombre'],
                $_POST['apellido'],
                $_POST['email'],
                $_POST['especialidad']
            );
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        if (!empty($_POST['id'])) {
            $docente->eliminar($_POST['id']);
        }
    } else {
        $docente->registrar(
            $_POST['nombre'],
            $_POST['apellido'],
            $_POST['email'],
            $_POST['especialidad']
        );
    }
}

header("Location: ../index.php?tab=docentes");
?>
