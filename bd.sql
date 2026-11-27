-- Active: 1784880473929@@127.0.0.1@3306
CREATE DATABASE landingpag

USE landingpag

CREATE TABLE registros(
    nombre VARCHAR(50),
    apellidos VARCHAR(50),
    email VARCHAR(50),
    telefono VARCHAR(20),
    modalidad VARCHAR(15),
    mensaje VARCHAR(500),
    acepto VARCHAR(10)

);

ALTER TABLE registros
MODIFY aceptar TINYINT(1) NOT NULL DEFAULT 0;