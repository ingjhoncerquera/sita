<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'laboratorio2';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';

    private $conn = null;

    /**
     * Establece y devuelve la conexión a la base de datos.
     */
    public function conectar()
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {

            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";

            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false
                ]
            );

            return $this->conn;

        } catch (PDOException $e) {

            die(
                'Error de conexión con la base de datos: ' .
                $e->getMessage()
            );
        }
    }
}
?>
