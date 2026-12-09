CREATE DATABASE IF NOT EXISTS valorant;
USE valorant;

CREATE TABLE IF NOT EXISTS agente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    funcao VARCHAR(30) NOT NULL,
    pais VARCHAR(50) NOT NULL,
    ultimate VARCHAR(60) NOT NULL,
    dificuldade INT NOT NULL
);

INSERT INTO agente (nome, funcao, pais, ultimate, dificuldade) VALUES
('Jett', 'Duelista', 'Coreia do Sul', 'Blade Storm', 2),
('Sage', 'Sentinela', 'China', 'Resurrection', 1);
