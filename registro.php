<?php
// registro.php
session_start();

// 1. Generar el Token Anti-CSRF si no existe (Mitigación obligatoria)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Cargar las clases orientadas a objetos requeridas por la rúbrica
require_once 'AuthAdmin.php';
require_once 'RegistroForm.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. Validación de seguridad Anti-CSRF inmediata
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Error de validación: Solicitud sospechosa o Token CSRF inválido.");
    }

    // 3. Capturar las variables originales del formulario
    $nombre            = $_POST['nombre'] ?? '';
    $usuario           = $_POST['usuario'] ?? ''; // Correo electrónico
    $password          = $_POST['password'] ?? '';
    $confirmarPassword = $_POST['confirmar_password'] ?? ''; // Requisito de coincidencia
    $sexo              = $_POST['sexo'] ?? '';

    // Instanciar la clase del formulario requerida
    $registroForm = new RegistroForm();

    // 4. Utilizar los métodos con responsabilidad mínima de la clase RegistroForm
    if ($registroForm->validar($nombre, $usuario, $password, $confirmarPassword, $sexo)) {
        
        // Verificar duplicados usando la lógica de la clase
        if ($registroForm->esUsuarioDuplicado($usuario)) {
            $mensaje = "<p style='color: red;'>El correo electrónico ya está registrado.</p>";
        } else {
            // El método registrar() internamente sanitiza con la clase Sanitizador
            // y aplica el password_hash() de forma segura
            if ($registroForm->registrar($nombre, $usuario, $password, $sexo)) {
                $mensaje = "<p style='color: green;'>¡Registro exitoso! Ya puedes <a href='login.php'>Iniciar Sesión</a>.</p>";
            } else {
                $mensaje = "<p style='color: red;'>Hubo un error interno al registrar el usuario.</p>";
            }
        }
    } else {
        // Capturar y estructurar los errores de validación del objeto
        $errores = $registroForm->getErrores();
        $mensaje = "<div style='color: red; margin-bottom: 15px; text-align: left;'>" . implode("<br>", $errores) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo de Registro - Sistema Seguridad</title>
    <script>
        // Función AJAX para comprobar la existencia del usuario en tiempo real
        function comprobarUsuario() {
            var usuario = document.getElementById("usuario").value;
            if (usuario.length == 0) {
                document.getElementById("status_usuario").innerHTML = "";
                return;
            }
            
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("status_usuario").innerHTML = xhr.responseText;
                }
            };
            xhr.open("GET", "comprobar_usuario.php?usuario=" + encodeURIComponent(usuario), true);
            xhr.send();
        }
    </script>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9;">
    <div style="max-width: 450px; margin: 40px auto; padding: 30px; border: 1px solid #e0e0e0; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h2>Registro de Nuevo Usuario</h2>
        
        <?= $mensaje ?>

        <form method="POST" action="registro.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

            <label>Nombre Completo *:</label><br>
            <input type="text" name="nombre" value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>" required style="width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; box-sizing: border-box;"><br>

            <label>Correo Electrónico (Usuario) *:</label><br>
            <input type="email" id="usuario" name="usuario" onkeyup="comprobarUsuario()" value="<?= isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : '' ?>" required style="width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box;"><br>
            <span id="status_usuario" style="font-size: 13px; display: block; margin-top: 5px; margin-bottom: 15px;"></span>

            <label>Contraseña *:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; box-sizing: border-box;"><br>

            <label>Confirmar Contraseña *:</label><br>
            <input type="password" name="confirmar_password" required style="width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; box-sizing: border-box;"><br>

            <label>Sexo *:</label><br style="margin-bottom: 5px;">
            <input type="radio" name="sexo" value="M" <?= (isset($_POST['sexo']) && $_POST['sexo'] === 'M') ? 'checked' : '' ?> required> Masculino
            <input type="radio" name="sexo" value="F" <?= (isset($_POST['sexo']) && $_POST['sexo'] === 'F') ? 'checked' : '' ?> required> Femenino
            <br><br>

            <button type="submit" style="width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer;">
                Registrarse
            </button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </p>
    </div>
</body>
</html>