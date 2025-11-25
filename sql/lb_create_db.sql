-- Crea la base de datos (si no existe) con soporte para caracteres Unicode
CREATE DATABASE IF NOT EXISTS lb_parcial_plp3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- Selecciona la base de datos para trabajar en ella
USE lb_parcial_plp3;

-- Tabla de usuarios
CREATE TABLE lb_users (
  id INT AUTO_INCREMENT PRIMARY KEY,  -- ID único e incremental
  username VARCHAR(50) NOT NULL UNIQUE,  -- Nombre de usuario único
  password_hash VARCHAR(255) NOT NULL,  -- Contraseña encriptada
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Fecha de creación
);

-- Tabla de partidas jugadas
CREATE TABLE lb_games (
  id INT AUTO_INCREMENT PRIMARY KEY,  -- ID único de la partida
  user_id INT NOT NULL,  -- ID del usuario que jugó
  opponent VARCHAR(50) DEFAULT 'CPU',  -- Nombre del oponente
  user_move ENUM('piedra','papel','tijera') NOT NULL,  -- Jugada del usuario
  opponent_move ENUM('piedra','papel','tijera') NOT NULL,  -- Jugada del oponente
  result ENUM('win','lose','draw') NOT NULL,  -- Resultado de la partida
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  -- Fecha de la partida
  FOREIGN KEY (user_id) REFERENCES lb_users(id) ON DELETE CASCADE  -- Referencia al usuario
);

-- Tabla de puntajes acumulados
CREATE TABLE lb_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,  -- ID único
  user_id INT NOT NULL,  -- ID del usuario
  wins INT DEFAULT 0,  -- Contador de victorias
  losses INT DEFAULT 0,  -- Contador de derrotas
  draws INT DEFAULT 0,  -- Contador de empates
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,  -- Última actualización
  FOREIGN KEY (user_id) REFERENCES lb_users(id) ON DELETE CASCADE  -- Referencia al usuario
);

INSERT INTO `lb_users` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'luciano', '', '2025-11-25 21:28:29');

INSERT INTO `lb_scores` (`id`, `user_id`, `wins`, `losses`, `draws`, `updated_at`) VALUES
(2, 1, 6, 1, 7, '2025-11-25 21:35:33');