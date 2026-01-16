<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Académico</title>
     <link rel="icon" type="image/x-icon" href="assets/favicon-16x16.png">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<header>
    <div class="header-top">
        <h1>Sistema Académico</h1>
        <div class="user-info">
            <span><?= $_SESSION['usuario_nombre'] ?? 'Usuario' ?></span>
            <a href="controllers/LogoutController.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>
</header>
