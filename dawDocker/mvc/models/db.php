<?php

function conectar() {
    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    ];
    $host=getenv('DB_HOST');
    $db=getenv('DB_DB');
    $user=getenv('DB_USER');
    $pass=getenv('DB_PASS');
    return new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        $opciones
    );
}

