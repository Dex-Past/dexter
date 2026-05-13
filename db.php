<?php
function conectarMariaDB() {
    $host     = "localhost";
    $dbname   = "login_db";
    $user     = "root";
    $password = "";

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $user,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Error MariaDB: " . $e->getMessage());
    }
}

function conectarPostgres() {
    $conn = pg_connect("host=localhost dbname=slider_db user=postgres password=1234");
    if (!$conn) {
        die("Error PostgreSQL: no se pudo conectar");
    }
    return $conn;
}
?>