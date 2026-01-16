<?php
require_once "../config/database.php";
require_once "../models/Curso.php";

$db = new Database();
$conn = $db->conectar();
$curso = new Curso($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        if (!empty($_POST['id']) && !empty($_POST['nombre'])) {
            $curso->actualizar(
                $_POST['id'],
                $_POST['nombre'],
                $_POST['descripcion'],
                $_POST['docente_id']
            );
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        if (!empty($_POST['id'])) {
            $curso->eliminar($_POST['id']);
        }
    } else {
        $curso->registrar(
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['docente_id']
        );
    }
}

header("Location: ../index.php?tab=cursos");
?>
