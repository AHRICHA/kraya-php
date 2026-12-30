<?php

function db() {
    require __DIR__ . "/local.php";
    $host = "localhost";
    $dbname = "kari";
    $username = "root";

    $dsn ="mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $username, $passwd);
        $pdo ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $erreur){
        exit ("Erreur De Connexion");
    }
}

function redirect($url) {
    header("location: $url");
    exit;
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8" );
}

