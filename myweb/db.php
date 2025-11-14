<?php
function getPDO() {
    $host = "localhost";
    $dbname = "todo_app";
    $user = "root";
    $pass = "";

    try {
        return new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    } catch (PDOException $e) {
        die("Database connection error: " . $e->getMessage());
    }
}
