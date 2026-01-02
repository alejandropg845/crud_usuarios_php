CREATE DATABASE IF NOT EXISTS usuariosdb;

USE usuariosdb;

CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    documento VARCHAR(20) NOT NULL,
    contrasena VARCHAR(255) NOT NULL
);
