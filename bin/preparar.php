<?php

declare(strict_types=1);

// Prepara la base una sola vez. Nunca reemplaza una base ya utilizada.
$raiz = dirname(__DIR__);
$ruta = $raiz . '/writable/comisiones.db';
if (is_file($ruta) && filesize($ruta) > 0) {
    echo "Se conserva la base SQLite existente.\n";
    exit(0);
}

$db = new SQLite3($ruta);
$db->enableExceptions(true);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec('BEGIN IMMEDIATE');
try {
    foreach (['esquema', 'datos'] as $archivo) {
        $sql = file_get_contents("$raiz/app/Database/$archivo.sql");
        if ($sql === false) {
            throw new RuntimeException("No se pudo leer $archivo.sql");
        }
        $db->exec($sql);
    }
    $db->exec('COMMIT');
    echo "Base SQLite preparada en writable/comisiones.db\n";
} catch (Throwable $error) {
    $db->exec('ROLLBACK');
    throw $error;
} finally {
    $db->close();
}
