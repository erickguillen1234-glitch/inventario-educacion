CREATE DATABASE IF NOT EXISTS inventario_educacion
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE inventario_educacion;

CREATE TABLE IF NOT EXISTS tbl_propietario_educacion (
  id_propietario INT AUTO_INCREMENT PRIMARY KEY,
  ced_propietario VARCHAR(10) NOT NULL UNIQUE,
  ape_propietario VARCHAR(100) NOT NULL,
  nom_propietario VARCHAR(100) NOT NULL,
  cor_propietario VARCHAR(150) NULL,
  tel_propietario VARCHAR(15) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_bienes (
  id_bien INT AUTO_INCREMENT PRIMARY KEY,
  cod_bien VARCHAR(15) NOT NULL UNIQUE,
  nom_bien VARCHAR(240) NOT NULL,
  ubi_bien VARCHAR(100) NOT NULL,
  est_bien VARCHAR(50) NOT NULL,
  usu_bien VARCHAR(15) NOT NULL,
  pro_bien INT NOT NULL,
  CONSTRAINT fk_bienes_propietario
    FOREIGN KEY (pro_bien)
    REFERENCES tbl_propietario_educacion(id_propietario)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;
