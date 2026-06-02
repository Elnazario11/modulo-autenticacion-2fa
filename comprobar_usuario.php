<?php
// comprobar_usuario.php
require_once 'AuthAdmin.php';

$usuarioInput = trim($_GET['usuario'] ?? '');

if (!empty($usuarioInput)) {
    $auth = new AuthAdmin();
    $user = $auth->buscarUsuario($usuarioInput);

    if ($user) {
        // El usuario ya existe en el sistema
        echo "<span style='color: red;'>❌ Este correo ya está registrado.</span>";
    } else {
        // El usuario está disponible
        echo "<span style='color: green;'>✔ Correo disponible para registro.</span>";
    }
}