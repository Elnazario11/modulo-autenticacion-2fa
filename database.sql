-- 1. Crear la base de datos (si no existe)
CREATE DATABASE IF NOT EXISTS `company_info` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `company_info`;

-- 2. Crear la tabla de usuarios con el soporte para 2FA (secret_2fa)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `Nombre` VARCHAR(255) NOT NULL,
  `Usuario` VARCHAR(255) NOT NULL UNIQUE, -- Aquí se almacena el correo electrónico
  `HashMagic` VARCHAR(255) NOT NULL,       -- Contraseña encriptada con password_hash()
  `Sexo` CHAR(1) NOT NULL,
  `secret_2fa` VARCHAR(255) NULL           -- Clave secreta única para el Google Authenticator
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 3. Crear la tabla de auditoría para el registro de sesiones e intentos
CREATE TABLE IF NOT EXISTS `login_audit` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) NOT NULL,
  `ipRemoto` VARCHAR(255) NOT NULL,
  `status` VARCHAR(50) NOT NULL,             -- 'success', 'fail', '2fa_pending', '2fa_fail'
  `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `deteccion_anomalia` TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;