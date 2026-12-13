<?php
// Local configuration for the public edition. No credentials are stored in source.
function getDB(): PDO {
    static $db;
    if (!$db) {
        $host = getenv('RISE_DB_HOST') ?: '127.0.0.1';
        $name = getenv('RISE_DB_NAME') ?: 'rise';
        $user = getenv('RISE_DB_USER');
        if (!$user) throw new RuntimeException('Set RISE_DB_USER before starting PHP.');
        $db = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user,
            getenv('RISE_DB_PASSWORD') ?: '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
    }
    return $db;
}
