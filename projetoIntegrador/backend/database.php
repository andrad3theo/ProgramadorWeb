<?php
class Database {
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "bd_projetointegrador";

    public function conectar(): PDO {
        try {
        $conn = new PDO("mysql:host={$this->servername};dbname={$this->dbname};charset=utf8mb4", $this->username, $this->password);

        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conn;
        
        } catch(PDOException $e) {
            error_log("Erro de conexão: " . $e->getMessage());

            throw new RuntimeException("Não foi possível carregar o banco de dados.");
        }
    }
}