<?php
// index.php
require_once 'bloque_seguridad.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración Seguro</title>
</head>
<body>
    <div style="max-width: 800px; margin: 30px auto; padding: 20px; border: 1px solid #bbb;">
        <h1>Bienvenido al Sistema Centralizado</h1>
        <p><strong>Usuario Activo:</strong> <?= htmlspecialchars($_SESSION['user']) ?></p>
        <p style="color: green; font-weight: bold;">✔ Autenticación robusta de Dos Factores (2FA) activa de forma exitosa.</p>
        <hr>
        <p>Bajo la reglamentación de la <strong>Ley 81 de Protección de Datos Personales de Panamá</strong>, todas sus operaciones dentro de esta sesión son auditadas por motivos de seguridad informática e integridad del sistema.</p>
        <br>
        <a href="logout.php" style="color: red; font-weight: bold;">Cerrar sesión de manera segura</a>
    </div>
</body>
</html>