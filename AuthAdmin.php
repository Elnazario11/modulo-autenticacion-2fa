<?php
// AuthAdmin.php
require_once 'DB.php'; 

class AuthAdmin {
    private $db;

    public function __construct() {
        $this->db = DB::getConexion();
    }

    public function buscarUsuario($usuario) {
        $sql = "SELECT id, Nombre, Usuario, HashMagic, Sexo, secret_2fa FROM usuarios WHERE Usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function registrarAuditoria($usuario, $evento) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'; 
        $sql = "INSERT INTO login_audit (username, ipRemoto, status, deteccion_anomalia) VALUES (?, ?, ?, 0)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$usuario, $ip, $evento]);
    }

    public function guardarSecret2FA($idUsuario, $secret) {
        $sql = "UPDATE usuarios SET secret_2fa = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$secret, $idUsuario]);
    }
}
?>