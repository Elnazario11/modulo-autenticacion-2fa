<?php
// verificar_2fa.php
session_start();

// 1. REQUISITO DE RÚBRICA: Validar la sesión de la fase intermedia temporal
if (!isset($_SESSION['fase_qr_pendiente']) || !isset($_SESSION['temp_id'])) {
    header("Location: login.php");
    exit;
}

require 'vendor/autoload.php';
require_once 'AuthAdmin.php';
use Sonata\GoogleAuthenticator\GoogleAuthenticator;

$mensaje = '';
$auth = new AuthAdmin();

// 2. Generar el Token Anti-CSRF si no existe (Requisito de mitigación)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 3. Procesar el formulario POST de forma limpia
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Validación de seguridad obligatoria Anti-CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Error de validación: Token CSRF inválido.");
    }

    // Capturar la entrada del código (Uso de variables simples)
    $codigo_usuario = trim($_POST['codigo_2fa'] ?? '');
    
    // Buscar los datos frescos del usuario usando la sesión temporal unificada
    $userFull = $auth->buscarUsuario($_SESSION['temp_email']);
    
    if ($userFull && !empty($userFull->secret_2fa)) {
        $g = new GoogleAuthenticator();
        
        // Comprobar matemáticamente el TOTP de 6 dígitos
        if ($g->checkCode($userFull->secret_2fa, $codigo_usuario)) {
            
            // SE CREA LA SESIÓN DEFINITIVA DE ACCESO EXITOSO
            $_SESSION['autenticado'] = "SI"; 
            $_SESSION['user'] = $userFull->Usuario;
            $_SESSION['usuario_firmado'] = $userFull->Usuario; // Para logs internos
            
            // Registrar bitácora de éxito total
            $auth->registrarAuditoria($userFull->Usuario, 'success');
            
            // DESTRUIR de forma segura todas las variables de la fase intermedia temporal
            unset($_SESSION['fase_qr_pendiente'], $_SESSION['temp_id'], $_SESSION['temp_email']);
            
            header("Location: index.php");
            exit;
        } else {
            // El código falló (No coincide o ya expiró el tiempo de 30 segundos)
            $auth->registrarAuditoria($_SESSION['temp_email'], '2fa_fail');
            $mensaje = "Código temporal incorrecto o expirado.";
        }
    } else {
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación de Segundo Factor</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9;">
    <div style="max-width: 400px; margin: 80px auto; padding: 30px; border: 1px solid #e0e0e0; background: #fff; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h2>Autenticación de Dos Factores (2FA)</h2>
        <p style="color: #666; font-size: 14px;">Abre tu aplicación móvil <strong>Google Authenticator</strong> e introduce el código dinámico de 6 dígitos.</p>
        
        <?php if($mensaje): ?>
            <p style="color: red; font-weight: bold; font-size: 14px;"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="verificar_2fa.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

            <input type="text" name="codigo_2fa" placeholder="000000" maxlength="6" required style="font-size: 24px; width: 180px; text-align: center; letter-spacing: 4px; padding: 6px; border: 2px solid #ccc; border-radius: 4px;"><br><br>
            <button type="submit" style="padding: 10px 25px; font-size: 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%;">Verificar Código</button>
        </form>
    </div>
</body>
</html>