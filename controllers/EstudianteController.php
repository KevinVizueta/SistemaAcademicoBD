<?php
require_once "../config/database.php";
require_once "../models/Estudiante.php";

$db = new Database();
$conn = $db->conectar();
$estudiante = new Estudiante($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        if (!empty($_POST['id']) && !empty($_POST['nombre']) && !empty($_POST['apellido'])) {
            $estudiante->actualizar(
                $_POST['id'],
                $_POST['nombre'],
                $_POST['apellido'],
                $_POST['email']
            );
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        if (!empty($_POST['id'])) {
            $estudiante->eliminar($_POST['id']);
        }
    } else {
        if (!empty($_POST['nombre']) && !empty($_POST['apellido'])) {
            $estudiante->registrar(
                $_POST['nombre'],
                $_POST['apellido'],
                $_POST['email']
            );
        }
    }
}

header("Location: ../index.php?tab=estudiantes");
?>
