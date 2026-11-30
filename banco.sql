CREATE DATABASE IF NOT EXISTS loginphp
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE loginphp;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    nome VARCHAR(120) NOT NULL,
    quantidade INT UNSIGNED NOT NULL,
    valor DECIMAL(10,2) UNSIGNED NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

insert into usuarios (usuario, senha)
values  ('Marcio', '135'),
		('Lucas', '246'),
		('Daniel', '789' );