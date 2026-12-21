<?php
class Database
{
    private $host;
    private $nama_database;
    private $username;
    private $password;
    private $port;
    public $connection;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASSWORD') ?: '';
        $this->nama_database = getenv('DB_NAME') ?: 'magang-semester7';
        $this->port = (int) (getenv('DB_PORT') ?: 3306);
    }

    public function getConnection()
    {
        $this->connection = null;

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $this->host,
                $this->port,
                $this->nama_database
            );

            $this->connection = new PDO($dsn, $this->username, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log('PDO connection failed: ' . $e->getMessage());
        }

        return $this->connection;
    }
}
