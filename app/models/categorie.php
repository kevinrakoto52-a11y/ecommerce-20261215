<?php

declare(strict_types=1);

function db_shop(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbPath = dirname(__DIR__, 2) . '/data/shop.db';

    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function liste_categories(): array
{
    $stmt = db_shop()->query('SELECT id, nom FROM categorie ORDER BY id ASC');

    return $stmt->fetchAll();
}