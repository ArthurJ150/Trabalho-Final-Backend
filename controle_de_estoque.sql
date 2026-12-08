CREATE DATABASE IF NOT EXISTS controle_de_estoque;
USE controle_de_estoque;

CREATE TABLE IF NOT EXISTS categoria (
    id_categoria INT NOT NULL AUTO_INCREMENT,
    categoria VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_categoria)
);

CREATE TABLE IF NOT EXISTS usuarios (
    id_Usuario INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_Usuario)
);

CREATE TABLE IF NOT EXISTS objeto (
    id_objeto INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    situacao ENUM('disponivel', 'emprestado', 'vendido') NOT NULL,
    id_categoria INT NOT NULL,
    PRIMARY KEY (id_objeto),
    FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
);

