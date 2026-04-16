CREATE DATABASE IF NOT EXISTS pweb_modul6
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pweb_modul6;

CREATE TABLE IF NOT EXISTS users (
    id       INT(20)      NOT NULL AUTO_INCREMENT,
    username VARCHAR(20)  NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password) VALUES
    ('admin', MD5('admin123')),
    ('siswa', MD5('rahasia'));
