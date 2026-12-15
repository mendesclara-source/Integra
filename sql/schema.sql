-- Banco da Integra+. Se a hospedagem não permitir CREATE DATABASE,
-- crie o banco "integra" pelo painel e rode só o CREATE TABLE.
CREATE DATABASE IF NOT EXISTS integra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE integra;

CREATE TABLE IF NOT EXISTS mensagens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    assunto VARCHAR(150) NOT NULL,
    conteudo TEXT NOT NULL,
    email_enviado TINYINT(1) NOT NULL DEFAULT 0,
    ip VARCHAR(45) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
