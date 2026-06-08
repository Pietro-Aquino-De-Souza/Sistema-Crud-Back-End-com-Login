-- Banco de dados: gerenciamento_produtos
CREATE DATABASE IF NOT EXISTS gerenciamento_produtos
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gerenciamento_produtos;

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  descricao TEXT NOT NULL,
  categoria VARCHAR(80) NOT NULL,
  quantidade INT NOT NULL DEFAULT 0,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  data_cadastro DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de usuários para login
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(60) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuário padrão: admin / admin123 (hash bcrypt)
INSERT INTO usuarios (usuario, senha) VALUES
('admin', '$2b$12$8H0gTHH4IbI8/CSZTPInluRgRjQQRtCcjB2aXjtE4kTqVEQsEejda');

-- Dados de exemplo (opcional)
INSERT INTO produtos (nome, descricao, categoria, quantidade, preco, data_cadastro) VALUES
('Caneta Azul', 'Caneta esferográfica azul 1.0mm', 'Papelaria', 150, 2.50, '2020-06-15'),
('Caderno 96 folhas', 'Caderno universitário capa dura', 'Papelaria', 40, 18.90, '2020-06-15'),
('Mouse USB', 'Mouse óptico com fio USB', 'Informática', 25, 39.90, '2020-06-15');

