<?php
require_once __DIR__ . "./database.php";

class Usuario {
    private PDO $conn;
    public function __construct(){
        $database = new Database();
        $this->conn = $database->conectar();
    }

    // Verificar se CPF ou e-mail já estão cadastrados
    public function verificarDados(string $cpf, string $email): bool {
        $sql = "SELECT COUNT(*)
                FROM tb_usuarios
                WHERE cpf = :cpf OR email = :email";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            "cpf" => $cpf,
            "email" => $email
        ]);

        return $stmt->fetchColumn() > 0;
    }

    public function buscarPorEmail(string $email): array | false {

    $sql = "SELECT *
            FROM tb_usuarios
            WHERE email = :email";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute(["email" => $email]);

    return $stmt->fetch();
    }

    public function buscarPorId(int $id): array | false {
        $sql = "SELECT id_usuario, nome, cpf, email
            FROM tb_usuarios
            WHERE id_usuario = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute(["id" => $id]);

    return $stmt->fetch();
    }

    public function cadastrar(string $nome, string $cpf, string $email, string $senha, bool $notificacao): string {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tb_usuarios (nome, cpf, email, senha, notificacao) VALUES (:nome, :cpf, :email, :senha, :notificacao)";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute(['nome' => $nome, 'cpf' => $cpf, 'email' => $email, 'senha' => $senhaHash, 'notificacao' => $notificacao]);

        return $this->conn->lastInsertId();
    }

    public function editar(int $id, string $nome, string $email): bool {
        $sql = "UPDATE tb_usuarios SET nome = :nome, email = :email WHERE id_usuario = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute(['id' => $id, 'nome'=> $nome, 'email' => $email]);
    }

    public function deletar(int $id): bool {
        $sql = "UPDATE tb_usuarios SET status = :status WHERE id_usuario = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute(['status' => 'Inativo', 'id' => $id]);
    }
}