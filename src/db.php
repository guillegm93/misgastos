<?php
declare(strict_types=1);

function db(): PDO{
    static $pdo = null;

    if($pdo === null){
        $dir = __DIR__ . '/../data';
        if(!is_dir($dir)){
            mkdir($dir, 0755, true);
        }
        $pdo = new PDO('sqlite:' . $dir . '/gastos.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $pdo->exec('CREATE TABLE IF NOT EXISTS gastos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        fecha TEXT NOT NULL,
        concepto TEXT NOT NULL,
        categoria TEXT NOT NULL,
        importe REAL NOT NULL,
        creado_en TEXT DEFAULT CURRENT_TIMESTAMP
        )');
    }

    return $pdo;
}