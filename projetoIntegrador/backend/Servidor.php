<?php
require_once __DIR__ . "./database.php";

class Servidor {
    private PDO $conn;
    public function __construct(){
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function cadastrar() {
        $nome = "João";
        $email = "joao@email.com";
        $senha = "123";
        $categoria = "Moderador";
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tb_servidores (nome, email, senha, categoria) VALUES (:nome, :email, :senha, :categoria)";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute(['nome' => $nome, 'email' => $email, 'senha' => $senhaHash, 'categoria' => $categoria]);
    }

    public function buscarPorEmail(string $email): array | false {
        $sql = "SELECT *
                FROM tb_servidores
                WHERE email = :email";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["email" => $email]);

        return $stmt->fetch();
    }
}