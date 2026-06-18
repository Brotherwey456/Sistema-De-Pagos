<?php

class Conexion
{
    private static $db = null;
    private static $dbPagos = null;

    public static function conectar()
    {
        if (self::$db !== null) {
            return self::$db;
        }

        $config = require __DIR__ . '/config.php';
        $db = $config['database'];

        try {
            $dsn = "{$db['driver']}:host={$db['host']};port={$db['port']};dbname={$db['dbname']};charset=utf8mb4";
            self::$db = new PDO($dsn, $db['username'], $db['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return self::$db;
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
            exit;
        }
    }

    public static function conectarPagos()
    {
        if (self::$dbPagos !== null) {
            return self::$dbPagos;
        }

        $config = require __DIR__ . '/config.php';
        $db = $config['database_pagos'];

        try {
            $dsn = "{$db['driver']}:host={$db['host']};port={$db['port']};dbname={$db['dbname']};charset=utf8mb4";
            self::$dbPagos = new PDO($dsn, $db['username'], $db['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return self::$dbPagos;
        } catch (PDOException $e) {
            error_log('Database pagos connection error: ' . $e->getMessage());
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
            exit;
        }
    }
}
