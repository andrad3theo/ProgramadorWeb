<?php
require_once __DIR__ . "./database.php";

class Reclamacao {
    private PDO $conn;
    public function __construct(){
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM tb_reclamacoes_anonimas ORDER BY dataInicial DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array | false {
        $sql = "SELECT * FROM tb_reclamacoes_anonimas WHERE id_reclamacao = :id ORDER BY dataInicial";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    private function gerarProtocolo(): string {
        do {
            $protocolo = (string) random_int(10000000000, 99999999999);

            $sql = "SELECT COUNT(*) FROM tb_reclamacoes_anonimas WHERE protocolo = :protocolo";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute(['protocolo' => $protocolo]);

            $existe = $stmt->fetchColumn();

        } while ($existe > 0);

        return $protocolo;
    }

    private function gerarSenha(): string {
        $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

        $senha = '';

        for ($i = 0; $i < 8; $i++) {
            $senha .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }

        return $senha;
    }

    public function cadastrar(string $categoria, string $assunto, string $descricao, string $sugestao, string $bairro, string $rua, string $complemento): array {
        $protocolo = $this->gerarProtocolo();
        $senha = $this->gerarSenha();

        // Upload da foto
        $foto = null;

        // Verifica se o usuário enviou um arquivo
        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {

            // Armazena os dados do arquivo em uma variável
            $arquivo = $_FILES["foto"];

            // Verifica se ocorreu algum erro no upload
            if ($arquivo["error"] !== UPLOAD_ERR_OK) {
                throw new RuntimeException("Erro ao enviar a foto.");
            }

            // Verifica o tamanho (máximo 5 MB)
            if ($arquivo["size"] > 5 * 1024 * 1024) {
                throw new RuntimeException("A foto deve ter no máximo 5 MB.");
            }

            // Valida o tipo real do arquivo
            // Cria um objeto da classe finfo
            $finfo = new finfo(FILEINFO_MIME_TYPE); // O parâmetro FILEINFO_MIME_TYPE indica que queremos identificar o tipo MIME do arquivo
            $mime = $finfo->file($arquivo["tmp_name"]); // O método file() analisa o arquivo temporário e retorna seu tipo

            $tiposPermitidos = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (!isset($tiposPermitidos[$mime])) {
                throw new RuntimeException("Formato de imagem não permitido.");
            }

            // Cria a pasta caso não exista
            $pasta = __DIR__ . "/uploads/";

            if (!is_dir($pasta)) {
                mkdir($pasta, 0775, true);
            }

            // Gera nome único para a imagem
            $nomeArquivo = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$mime];

            $destino = $pasta . $nomeArquivo;

            // Faz o upload do arquivo
            if (!move_uploaded_file($arquivo["tmp_name"], $destino)) {
                throw new RuntimeException("Não foi possível salvar a foto.");
            }

            // Caminho que será armazenado no banco
            $foto = "uploads/" . $nomeArquivo;
        }

        $sql = "INSERT INTO tb_reclamacoes_anonimas (protocolo, senha, categoria, assunto, descricao, sugestao, bairro, rua, complemento, foto) VALUES (:protocolo, :senha, :categoria, :assunto, :descricao, :sugestao, :bairro, :rua, :complemento, :foto)";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute(['protocolo' => $protocolo, 'senha' => $senha, 'categoria' => $categoria, 'assunto' => $assunto, 'descricao' => $descricao, 'sugestao' => $sugestao, 'bairro' => $bairro, 'rua' => $rua, 'complemento' => $complemento, 'foto' => $foto]);

        return ['id' => $this->conn->lastInsertId(), 'protocolo' => $protocolo, 'senha' => $senha];
    }

    public function editar(int $id, string $status, string $categoria): bool {
        if ($status === "Finalizada") {
            $data = new DateTime("now");
            $fim = $data->format("Y-m-d H:i:s");

            $sql = "UPDATE tb_reclamacoes_anonimas SET status = :status, categoria = :categoria, dataFinal = :fim  WHERE id_reclamacao = :id";

            $stmt = $this->conn->prepare($sql);

            return $stmt->execute(['id' => $id, 'status'=> $status, 'fim'=> $fim, 'categoria' => $categoria]);
        }
        else {
            $sql = "UPDATE tb_reclamacoes_anonimas SET status = :status, categoria = :categoria WHERE id_reclamacao = :id";

            $stmt = $this->conn->prepare($sql);

            return $stmt->execute(['id' => $id, 'status'=> $status, 'categoria' => $categoria]);
        }
    }

    public function cancelar(int $id): bool {
        $status = "Cancelada";

        $sql = "UPDATE tb_reclamacoes_anonimas SET status = :status WHERE id_reclamacao = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function pesquisar(string $protocolo, string $senha): array | false {
        $sql = "SELECT * FROM tb_reclamacoes_anonimas WHERE protocolo = :protocolo AND senha = :senha";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute(["protocolo"=> $protocolo, "senha"=> $senha]);

        return $stmt->fetch();
    }

    public function filtrar(string $inicio, string $fim): array {
        $sql = "SELECT *
                FROM tb_reclamacoes_anonimas
                WHERE dataInicial >= :inicio
                AND dataInicial < DATE_ADD(:fim, INTERVAL 1 DAY)
                ORDER BY dataInicial DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            "inicio" => $inicio . " 00:00:00",
            "fim" => $fim
        ]);

        return $stmt->fetchAll();
    }
}


