<?php
session_start();

include_once("./head.php");
require_once __DIR__ . "/../backend/Usuario.php";

// Verifica se existe usuário logado
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$usuario = new Usuario();

$id = (int) $_SESSION["id_usuario"];

// Busca os dados do usuário
$dadosUsuario = $usuario->buscarPorId($id);

if (!$dadosUsuario) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Recupera mensagem da sessão
$mensagem = $_SESSION["mensagem"] ?? "";
$tema = $_SESSION["tema"] ?? "";

// Remove as mensagens da sessão
unset($_SESSION["mensagem"], $_SESSION["tema"]);
?>

<?php if (!empty($mensagem)): ?>

    <div class="container mt-3">
        <div class="alert alert-<?= htmlspecialchars($tema) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($mensagem) ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    </div>

<?php endif; ?>

<div class="container my-5 min-vh-100">
    <div class="row d-flex justify-content-around">
        <div class="card col-8 p-3">
            <div class="card-body">
                <div class="row d-flex justify-content-around">
                    <h3 class="card-title text-success text-center col-12">Editar meus dados</h3>
                    <form action="../backend/gerenciarUsuario.php" method="post">
                        <div class="mb-3 col-12">
                            <label for="nome" class="form-label">Nome:</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($dadosUsuario["nome"]) ?>" required>
                        </div>
                        <div class="mb-3 col-12">
                            <label for="cpf" class="form-label">CPF:</label>
                            <input type="text" class="form-control" id="cpf" name="cpf" value="<?= htmlspecialchars($dadosUsuario["cpf"]) ?>" readonly>
                        </div>
                        <div class="mb-3 col-12">
                            <label for="email" class="form-label">E-mail:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($dadosUsuario["email"]) ?>" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-success" type="submit" name="acao" value="Editar">Salvar alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("./footer.php") ?>

</body>
</html>