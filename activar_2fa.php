<?php
// activar_2fa.php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validar que el usuario haya pasado el Paso 1 usando las variables correctas
if (!isset($_SESSION['auth_paso1']) || !isset($_SESSION['temp_user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'vendor/autoload.php';
require_once 'AuthAdmin.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

$auth = new AuthAdmin();
$g = new GoogleAuthenticator();

if (!isset($_SESSION['secret_temporal'])) {
    $_SESSION['secret_temporal'] = $g->generateSecret();
}

$secret = $_SESSION['secret_temporal'];
$correo = trim($_SESSION['temp_username']); 
$issuer = 'SistemaUTP_2FA'; 

$otpauth_url = "otpauth://totp/" . rawurlencode($issuer) . ":" . rawurlencode($correo) . "?secret=" . $secret . "&issuer=" . rawurlencode($issuer);
$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&ecc=M&data=' . urlencode($otpauth_url);

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo_usuario = trim($_POST['codigo_2fa'] ?? '');

    if ($g->checkCode($secret, $codigo_usuario)) {
        try {
            // Guardar usando el ID sincronizado
            $auth->guardarSecret2FA($_SESSION['temp_user_id'], $secret);
            $auth->registrarAuditoria($correo, '2fa_activated');
            
            $_SESSION['autenticado'] = "SI";
            $_SESSION['user'] = $correo;
            
            unset($_SESSION['auth_paso1'], $_SESSION['secret_temporal'], $_SESSION['temp_user_id'], $_SESSION['temp_username'], $_SESSION['temp_email']);
            
            header("Location: index.php");
            exit;
        } catch (Exception $e) {
            $mensaje = "Error al actualizar las credenciales: " . $e->getMessage();
        }
    } else {
        $mensaje = "Código de verificación inválido.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configurar Segundo Factor (2FA)</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; padding-top: 50px;">

    <div style="max-width: 450px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e0e0e0; text-align: center;">
        
        <h2 style="color: #333; margin-bottom: 10px;">Configuración de Doble Factor (2FA)</h2>
        <p style="color: #666; font-size: 14px; margin-bottom: 25px;">
            Escanea el código QR con la aplicación <strong>Google Authenticator</strong> en tu celular:
        </p>

        <?php if($mensaje): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; font-size: 14px;">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <div style="margin: 20px 0;">
            <img src="<?= $qr_url ?>" alt="Código QR de Autenticación" style="border: 1px solid #ccc; padding: 10px; background: #fff; border-radius: 4px;">
        </div>
        
        <div style="background-color: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 25px; border: 1px dashed #bbb; text-align: left;">
            <p style="margin: 0; font-size: 13px; color: #555; font-weight: bold;">¿No puedes escanear el código QR?</p>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #333;">
                En tu app selecciona <strong>"Ingresar llave de configuración"</strong> e introduce esta clave:<br>
                <strong style="font-size: 15px; color: #007bff; letter-spacing: 1px; display: block; margin-top: 5px; text-align: center;"><?= $secret ?></strong>
            </p>
        </div>
        
        <form method="POST" action="activar_2fa.php" autocomplete="off">
            <label style="font-weight: bold; color: #333; display: block; margin-bottom: 8px;">Introduce el código dinámico de 6 dígitos:</label>
            <input type="text" name="codigo_2fa" placeholder="000000" maxlength="6" required style="width: 50%; padding: 10px; text-align: center; font-size: 18px; letter-spacing: 4px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 20px;"><br>
            
            <button type="submit" style="width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer;">Activar Cuenta</button>
        </form>
    </div>

</body>
</html>