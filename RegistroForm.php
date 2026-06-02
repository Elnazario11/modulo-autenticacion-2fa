<?php
// RegistroForm.php
require_once 'DB.php';
require_once 'Sanitizador.php';

class RegistroForm {
    private $db;
    private $errores = [];

    public function __construct() {
        $this->db = DB::getConexion();
    }

    // Responsabilidad 1: Validar reglas del negocio del formulario
    public function validar($nombre, $usuario, $password, $confirmarPassword, $sexo) {
        if (empty($nombre) || empty($usuario) || empty($password) || empty($sexo)) {
            $this->errores[] = "Todos los campos con asterisco son requeridos.";
        }
        if (!filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
            $this->errores[] = "El formato de correo electrónico no es válido.";
        }
        if ($password !== $confirmarPassword) {
            $this->errores[] = "Las contraseñas ingresadas no coinciden.";
        }
        if (strlen($password) < 6) {
            $this->errores[] = "La contraseña debe tener una longitud mínima de 6 caracteres.";
        }
        return empty($this->errores);
    }

    // Responsabilidad 2: Validar duplicados (Frontend/Backend asíncrono)
    public function esUsuarioDuplicado($correo) {
        $sql = "SELECT id FROM usuarios WHERE Usuario = :correo LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch() ? true : false;
    }

    // Responsabilidad 3: Almacenamiento e inserción en la base de datos
    public function registrar($nombre, $usuario, $password, $sexo) {
        // Sanitizar datos antes del procesamiento según el documento
        $nombreSanitizado = Sanitizador::texto($nombre);
        $correoSanitizado = Sanitizador::email($usuario);
        $sexoSanitizado   = Sanitizador::valorPermitido($sexo, ['M', 'F'], 'M');

        // Encriptar contraseña de manera segura (Crea la interfaz para el hash)
        $hashMagic = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (Nombre, Usuario, HashMagic, Sexo, secret_2fa) VALUES (?, ?, ?, ?, NULL)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombreSanitizado, $correoSanitizado, $hashMagic, $sexoSanitizado]);
    }

    public function getErrores() {
        return $this->errores;
    }
}