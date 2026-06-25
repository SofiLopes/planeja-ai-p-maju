CREATE DATABASE IF NOT EXISTS planeja_ai
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE planeja_ai;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS tarefas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  prazo DATE NOT NULL,
  observacao TEXT,
  criada_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ON DELETE CASCADE
);

-- Senha de teste para os dois usuarios: PlanejaAi@2026
INSERT INTO usuarios (id, nome, usuario, senha) VALUES
  (1, 'Maria Silva', 'maria', '$2y$10$EQ4ticxv7c3qPUKuWJB79ujfsQgol7B5/wvnoKALWwPB4GrsYj7ui'),
  (2, 'Joao Santos', 'joao', '$2y$10$EQ4ticxv7c3qPUKuWJB79ujfsQgol7B5/wvnoKALWwPB4GrsYj7ui')
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  usuario = VALUES(usuario),
  senha = VALUES(senha);
