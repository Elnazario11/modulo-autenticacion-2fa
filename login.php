<?php
// login.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
// 1. Generar el Token Anti-CSRF si no existe (Mitigación obligatoria de la rúbrica) 
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'AuthAdmin.php';
require_once 'Sanitizador.php'; 

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. Validación inmediata de seguridad Anti-CSRF 
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Error de validación: Solicitud sospechosa o Token CSRF inválido.");
    }

    // 3. Capturar y sanitizar las entradas usando los métodos estáticos 
    $username = Sanitizador::email($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? ''); 

    try {
        $auth = new AuthAdmin();
        $user = $auth->buscarUsuario($username);

        // 4. Verificar credenciales primarias (Paso 1)
        if ($user && password_verify($password, $user->HashMagic)) {
            
            // ... Dentro de login.php, cuando password_verify es TRUE:

            // Guardamos las variables de control con los nombres exactos que pide tu activador
            $_SESSION['auth_paso1']     = true; 
            $_SESSION['temp_user_id']   = $user->id;
            $_SESSION['temp_username']  = $user->Usuario; // El correo para el QR
            $_SESSION['temp_email']     = $user->Usuario; // Respaldo por si acaso

            // Registrar en la bitácora que el paso 1 fue superado
            $auth->registrarAuditoria($user->Usuario, '2fa_pending'); 

            // Evaluamos el secreto limpiando espacios
            $secret_check = isset($user->secret_2fa) ? trim($user->secret_2fa) : '';

            if (!empty($secret_check) && $secret_check !== 'NULL' && $secret_check !== '') {
                header("Location: verificar_2fa.php");
            } else {
                header("Location: activar_2fa.php"); // <--- Aquí viajará en limpio
            }
            exit;
            
        } else {
            // Las credenciales fallaron por completo
            $auth->registrarAuditoria($username, 'fail');
            $mensaje = "Usuario o contraseña incorrectos.";
        }
    } catch (Exception $e) {
        // En caso de error de base de datos o código, se muestra en pantalla para depurar
        $mensaje = "Error en el sistema: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9;">
    <div style="max-width: 400px; margin: 80px auto; padding: 30px; border: 1px solid #e0e0e0; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h2 style="text-align: center; margin-bottom: 20px; color: #333;">Control de Acceso</h2>
        
        <?php if($mensaje): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 14px; font-weight: bold;">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

            <label style="font-weight: bold; color: #555;">Correo Electrónico:</label><br>
            <input type="email" name="username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required style="width:100%; padding:10px; margin-top: 5px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"><br>

            <label style="font-weight: bold; color: #555;">Contraseña:</label><br>
            <input type="password" name="password" required style="width:100%; padding:10px; margin-top: 5px; margin-bottom: 25px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"><br>

            <button type="submit" style="width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer;">Siguiente Paso</button>
        </form>
        
        <div style="background: #eef2f7; border-left: 4px solid #0056b3; padding: 15px; border-radius: 4px; font-family: monospace; font-size: 12px; margin-top: 30px; text-align: left;">
            <strong>[Auditoría de Seguridad del Sistema]</strong><br>
            Conexión activa: <code>utp_user_web@localhost</code><br>
            Privilegios de base de datos asignados para este entorno:<br>
            - SELECT (Lectura de usuarios)<br>
            - INSERT (Registro de auditorías e intentos)<br>
            - UPDATE (Almacenamiento de Secret 2FA)<br>
            <br>
            <em>Comando de inspección ejecutado en servidor: SHOW GRANTS FOR 'utp_user_web'@'localhost';</em>
        </div>
    </div>
</body>
</html>