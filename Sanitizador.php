<?php
// Sanitizador.php

class Sanitizador {
    
    // Método 1: Sanitización de cadenas de texto generales (Nombre/Apellido)
    public static function texto($datos) {
        if (is_array($datos)) {
            return array_map([self::class, 'texto'], $datos);
        }
        $datos = trim($datos);
        // Evita inyecciones de código HTML/JavaScript (Ataques XSS)
        return htmlspecialchars($datos, ENT_QUOTES, 'UTF-8'); 
    }

    // Método 2: Sanitización específica para correos electrónicos
    public static function email($email) {
        $email = trim($email);
        // Remueve caracteres no permitidos en direcciones de correo según la rúbrica
        return filter_var($email, FILTER_SANITIZE_EMAIL); 
    }

    // Método 3: Validación estricta de listas fijas (Sexo)
    public static function valorPermitido($valor, array $permitidos, $defecto) {
        $valor = trim($valor);
        return in_array($valor, $permitidos) ? $valor : $defecto;
    }
}