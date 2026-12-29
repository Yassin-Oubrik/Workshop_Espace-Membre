
DROP DATABASE IF EXISTS espace_membre;

CREATE DATABASE espace_membre;

USE espace_membre;

-- 1. Table center
CREATE TABLE center (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

-- 2. Table formations
CREATE TABLE formations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_formation ENUM('IA', 'dev', 'cyber', 'data', 'design') NOT NULL,
    center_id INT NOT NULL,
    FOREIGN KEY (center_id) REFERENCES center(id) ON DELETE CASCADE;
);

-- 3. Table user
CREATE TABLE user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') NOT NULL DEFAULT 'client',
    center_id INT NOT NULL,
    FOREIGN KEY (center_id) REFERENCES center(id) ON DELETE CASCADE,
    formation_id INT DEFAULT NULL,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Table login
CREATE TABLE login (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
    date_connexion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Insertion du centre
INSERT INTO center (nom)
VALUES ('YouCode');

-- 6. Insertion des formations
INSERT INTO formations (nom_formation, center_id) VALUES
('dev', 1),
('IA', 1),
('cyber', 1),
('data', 1),
('design', 1);

-- 7. Insertion du gérant
INSERT INTO user (full_name, email, password, role, center_id)
VALUES ('Mohammed Briti', 'test@gmail.com', '123456', 'admin', 1);

