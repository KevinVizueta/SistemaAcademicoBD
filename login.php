<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema Académico</title>
         <link rel="icon" type="image/x-icon" href="assets/favicon-16x16.png">

    <link rel="stylesheet" href="assets/css/estilos.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .auth-card {
            background: linear-gradient(135deg, var(--bg-card) 0%, rgba(42, 31, 24, 0.5) 100%);
            padding: 40px;
            border-radius: 8px;
            border: 2px solid var(--border-gold);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
        }
        
        .auth-card h1 {
            font-family: 'Cinzel', serif;
            color: var(--gold-primary);
            text-align: center;
            margin: 0 0 30px 0;
            font-size: 1.8em;
        }
        
        .auth-form input {
            margin-bottom: 15px;
        }
        
        .auth-form button {
            margin-top: 20px;
            margin-bottom: 15px;
        }
        
        .auth-link {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.95em;
        }
        
        .auth-link a {
            color: var(--gold-primary);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .auth-link a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: rgba(220, 53, 69, 0.2);
            border-left: 4px solid #dc3545;
            color: #ff6b6b;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }
        
        .success-message {
            background: rgba(40, 167, 69, 0.2);
            border-left: 4px solid #28a745;
            color: #51cf66;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Iniciar Sesión</h1>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="error-message">
                    <?php
                    if ($_GET['error'] === 'credenciales') echo "Email o contraseña incorrectos";
                    elseif ($_GET['error'] === 'campos') echo "Por favor completa todos los campos";
                    elseif ($_GET['error'] === 'email_existe') echo "Este email ya está registrado";
                    ?>
                </div>
            <?php endif; ?>
            
            <?php
            if (isset($_SESSION['exito'])): ?>
                <div class="success-message">
                    <?= $_SESSION['exito'] ?>
                </div>
                <?php unset($_SESSION['exito']); ?>
            <?php endif; ?>
            
            <form method="POST" action="controllers/LoginController.php" class="auth-form">
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="password" name="contraseña" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
            </form>
            
            <div class="auth-link">
                ¿No tienes cuenta? <a href="registro.php">Registrate aquí</a>
            </div>
        </div>
    </div>
</body>
</html>
