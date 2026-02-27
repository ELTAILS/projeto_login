<?php

namespace App\Database;

use PDO;
use PDOException;

final class Conexao {
    private PDO $pdo;

    public function __construct() {
        $host = 'mysql:host=localhost;dbname=login_wagner;charset=utf8mb4';
        $username = 'root';
        $password = '';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($host, $username, $password, $options);
        } catch (PDOException $e) {
            throw new PDOException("Erro na conexão com o banco de dados!");
        }

    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}