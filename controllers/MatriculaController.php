<?php
require_once "../config/database.php";
require_once "../models/Matricula.php";

$db = new Database();
$conn = $db->conectar();
$matricula = new Matricula($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        if (!empty($_POST['id']) && !empty($_POST['estudiante_id']) && !empty($_POST['curso_id'])) {
            $matricula->actualizar(
                $_POST['id'],
                $_POST['estudiante_id'],
                $_POST['curso_id']
            );
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        if (!empty($_POST['id'])) {
            $matricula->eliminar($_POST['id']);
        }
    } else {
        $matricula->registrar(
            $_POST['estudiante_id'],
            $_POST['curso_id']
        );
    }
}

header("Location: ../index.php?tab=matriculas");
?>
