<?php

try {
    $connexion = new PDO(
        "mysql:host=127.0.0.1;dbname=espace_membre;port=3306;charset=utf8mb4",
        "espace_app",
        "MonPass123!"
    );

    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $erreur) {
    die("Erreur de connexion : " . $erreur->getMessage());
}
