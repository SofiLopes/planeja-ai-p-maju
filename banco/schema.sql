USE planeja_ai;

-- Recria os usuarios de teste com senha em hash.
-- Senha dos dois usuarios: password
INSERT INTO usuarios (id, nome, usuario, senha) VALUES
  (1, 'Maria Silva', 'maria', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi'),
  (2, 'Joao Santos', 'joao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi')
ON DUPLICATE KEY UPDATE
  nome = VALUES(nome),
  usuario = VALUES(usuario),
  senha = VALUES(senha);
