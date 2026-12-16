<?php
// ligacao.php — ligação à base de dados SQLite com PDO

function ligarBD(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $caminho = __DIR__ . '/jogadores.db';

    if (!file_exists($caminho)) {
        throw new RuntimeException("Base de dados não encontrada: $caminho");
    }

    $pdo = new PDO('sqlite:' . $caminho);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}

$db = ligarBD();