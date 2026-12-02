-- Criar a base de dados do projeto EmpregaJá
CREATE DATABASE IF NOT EXISTS empregaja_db;
USE empregaja_db;

-- TABELA DA PÁGINA DO MATHEUS (index.html) - Cadastro de E-mails / Newsletter
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserção de dados de teste
INSERT INTO newsletter (email) VALUES ('boninimatheus17@gmail.com');