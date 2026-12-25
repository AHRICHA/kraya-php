
<?php

require __dir__ . "/local.php";

$host = "localhost";
$dbname = "kari";
$username = "root";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

;

try {
    $pdo = new PDO($dsn, $username, $passwd);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "connexion succeced";
} catch (Pdoexception $erreur) {
    echo "erreur de connexion";
}
