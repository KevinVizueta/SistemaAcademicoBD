<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once "config/database.php";
require_once "models/Estudiante.php";
require_once "models/Docente.php";
require_once "models/Curso.php";
require_once "models/Matricula.php";

$db = new Database();
$conn = $db->conectar();

$estudiante = new Estudiante($conn);
$docente = new Docente($conn);
$curso = new Curso($conn);
$matricula = new Matricula($conn);

// Obtener la pestaña activa
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'estudiantes';

include "views/layout/header.php";
?>

<div class="container">
    <div class="tabs-menu">
        <a href="?tab=estudiantes" class="tab-btn <?= $tab === 'estudiantes' ? 'active' : '' ?>">
            <i class="icon">👥</i> Estudiantes
        </a>
        <a href="?tab=docentes" class="tab-btn <?= $tab === 'docentes' ? 'active' : '' ?>">
            <i class="icon">🎓</i> Docentes
        </a>
        <a href="?tab=cursos" class="tab-btn <?= $tab === 'cursos' ? 'active' : '' ?>">
            <i class="icon">📚</i> Cursos
        </a>
        <a href="?tab=matriculas" class="tab-btn <?= $tab === 'matriculas' ? 'active' : '' ?>">
            <i class="icon">📋</i> Matrículas
        </a>
    </div>

    <div class="tabs-content">
        <!-- Sección Estudiantes -->
        <?php if ($tab === 'estudiantes'): ?>
            <div class="tab-pane active">
                <div class="section-title">
                    <h2>Gestión de Estudiantes</h2>
                    <p>Registra y administra los estudiantes del sistema</p>
                </div>
                <div class="content-grid">
                    <div class="card card-primary">
                        <h3>Registrar Nuevo Estudiante</h3>
                        <?php include "views/estudiantes/registrar.php"; ?>
                    </div>
                    <div class="card card-secondary">
                        <h3>Listado de Estudiantes</h3>
                        <?php include "views/estudiantes/listar.php"; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Sección Docentes -->
        <?php if ($tab === 'docentes'): ?>
            <div class="tab-pane active">
                <div class="section-title">
                    <h2>Gestión de Docentes</h2>
                    <p>Registra y administra los docentes del sistema</p>
                </div>
                <div class="content-grid">
                    <div class="card card-primary">
                        <h3>Registrar Nuevo Docente</h3>
                        <?php include "views/docentes/registrar.php"; ?>
                    </div>
                    <div class="card card-secondary">
                        <h3>Listado de Docentes</h3>
                        <?php include "views/docentes/listar.php"; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Sección Cursos -->
        <?php if ($tab === 'cursos'): ?>
            <div class="tab-pane active">
                <div class="section-title">
                    <h2>Gestión de Cursos</h2>
                    <p>Registra y administra los cursos del sistema</p>
                </div>
                <div class="content-grid">
                    <div class="card card-primary">
                        <h3>Registrar Nuevo Curso</h3>
                        <?php include "views/cursos/registrar.php"; ?>
                    </div>
                    <div class="card card-secondary">
                        <h3>Listado de Cursos</h3>
                        <?php include "views/cursos/listar.php"; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Sección Matrículas -->
        <?php if ($tab === 'matriculas'): ?>
            <div class="tab-pane active">
                <div class="section-title">
                    <h2>Gestión de Matrículas</h2>
                    <p>Registra y administra las matrículas del sistema</p>
                </div>
                <div class="content-grid">
                    <div class="card card-primary">
                        <h3>Registrar Nueva Matrícula</h3>
                        <?php include "views/matriculas/registrar.php"; ?>
                    </div>
                    <div class="card card-secondary">
                        <h3>Listado de Matrículas</h3>
                        <?php include "views/matriculas/listar.php"; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include "views/layout/footer.php";
?>
