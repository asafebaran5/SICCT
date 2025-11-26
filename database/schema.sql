-- SICCT Database Schema
-- Banco de dados para o Simulador de Interface de Controle Terrestre

-- 1. Criação do Banco
CREATE DATABASE IF NOT EXISTS sicct_db;
USE sicct_db;

-- 2. Tabela de Usuários (Vulnerável: Senhas em texto claro)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(50) NOT NULL
);

-- Inserção do Administrador Padrão
-- Login: admin / Senha: admin123
INSERT INTO usuarios (usuario, senha) VALUES ('admin', 'admin123');

-- 3. Tabela de Comandos de Voo (Log de Comandos/Telemetria)
CREATE TABLE IF NOT EXISTS comandos_voo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destino VARCHAR(100),
    comando TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserção de Dados Simulados (Para a tela de Telemetria não iniciar vazia)
INSERT INTO comandos_voo (destino, comando, data_envio) VALUES 
('SAT-BRAS-1', 'INICIALIZACAO_SISTEMAS_SOLARES', NOW() - INTERVAL 2 DAY),
('SAT-BRAS-1', 'CALIBRACAO_GIROSCOPIO_X', NOW() - INTERVAL 1 DAY),
('SAT-METEO-2', 'DUMP_IMAGEM_INFRAVERMELHO', NOW() - INTERVAL 5 HOUR),
('SAT-COMMS-A', 'ALINHAMENTO_ANTENA_ALTA_GANHO', NOW() - INTERVAL 1 HOUR);