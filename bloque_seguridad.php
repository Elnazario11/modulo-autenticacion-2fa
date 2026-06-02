<?php
// bloque_seguridad.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Comprueba explícitamente el estado de autorización total
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== "SI") {
    // Limpieza de rastros por seguridad
    unset($_SESSION['Usuario'], $_SESSION['user']);
    session_destroy();
    header("Location: login.php");
    exit();
}