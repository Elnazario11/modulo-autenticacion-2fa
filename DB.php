<?php
// DB.php

class DB {
    private static $conexion = null;

    // Bloquear el constructor para evitar múltiples instancias (Patrón Singleton)
    private function __construct() {}

    public static function getConexion() {
        if (self::$conexion === null) {
            // Parámetros de configuración requeridos
            $host = 'localhost';
            $db   = 'company_info';
            
            // REQUISITO DE RÚBRICA: Cambiar 'root' por el usuario de privilegios mínimos
            $user = 'utp_user_web'; 
            $pass = 'SecureUTP2026!'; 
            
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            
            // Opciones recomendadas para el manejo de errores y fetch de datos
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Configura para devolver objetos por defecto (ej. $user->HashMagic)
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, 
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conexion = new PDO($dsn, $user, $pass, $options);
            } catch (\PDOException $e) {
                // Registrar el error de forma segura sin romper la visualización
                error_log("Error de conexión a la Base de Datos: " . $e->getMessage());
                die("Error crítico en el servidor de datos. Intente más tarde.");
            }
        }
        
        return self::$conexion;
    }
}