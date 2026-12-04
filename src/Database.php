<?php

class Database
{
    private array $config;
    private ?PDO $connection = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            $host = $this->config['host'] ?? 'localhost';
            $dbname = $this->config['dbname'] ?? '';
            $charset = $this->config['charset'] ?? 'utf8mb4';
            $username = $this->config['username'] ?? 'root';
            $password = $this->config['password'] ?? '';

            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

            try {
                $this->connection = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
            }
        }

        return $this->connection;
    }
}


