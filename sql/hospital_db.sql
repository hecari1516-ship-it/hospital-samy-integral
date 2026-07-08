-- ============================================
-- Hospital "SaMy Integral"
-- Script de creación de base de datos
-- ============================================

CREATE DATABASE IF NOT EXISTS hospital_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE hospital_db;

CREATE TABLE IF NOT EXISTS pacientes (
  id_paciente     INT AUTO_INCREMENT PRIMARY KEY,
  nombre          VARCHAR(80)  NOT NULL,
  apellido        VARCHAR(80)  NOT NULL,
  edad            INT          NOT NULL,
  sexo            VARCHAR(15)  NOT NULL,
  telefono        VARCHAR(20),
  direccion       VARCHAR(120),
  diagnostico     VARCHAR(120),
  fecha_ingreso   DATE         NOT NULL
);
