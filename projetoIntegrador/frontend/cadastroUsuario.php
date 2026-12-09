<?php
session_start();

include_once("./head.php");
require_once __DIR__ . "/../backend/Usuario.php";

$usuario = new Usuario();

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
                    <h3 class="card-title text-success text-center col-12">Cadastre-se aqui</h3>
                    <form action="../backend/gerenciarUsuario.php" method="post">
                        <div class="mb-3 col-12">
                            <label for="nome" class="form-label">Nome:</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        <div class="mb-3 col-12">
                            <label for="cpf" class="form-label">CPF:</label>
                            <input type="text" class="form-control" id="cpf" name="cpf" required>
                        </div>
                        <div class="mb-3 col-12">
                            <label for="email" class="form-label">E-mail:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3 col-12">
                            <label for="senha" class="form-label">Senha:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="senha" name="senha" required>
                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="mostrarSenha()"    >
                                    <i class="bi bi-eye" id="iconeSenha"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3 col-12">
                            <label for="confirmarSenha" class="form-label">Confirmar senha:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirmarSenha" name="confirmarSenha" required>
                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="mostrarConfirmarSenha()"    >
                                    <i class="bi bi-eye" id="iconeSenha"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3 col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notificacao" name="notificacao">
                                <label class="form-check-label" for="notificacao">
                                    Concordo em receber notificações por E-mail.
                                </label>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <input class="btn btn-success" type="submit" id="acao" name="acao" value="Cadastrar">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("./footer.php") ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

<script>
    function mostrarSenha() {

        const senha = document.getElementById("senha");
        const icone = document.getElementById("iconeSenha");

        if (senha.type === "password") {

            senha.type = "text";
            icone.classList.remove("bi-eye");
            icone.classList.add("bi-eye-slash");

        } else {

            senha.type = "password";
            icone.classList.remove("bi-eye-slash");
            icone.classList.add("bi-eye");

        }
    }

    function mostrarConfirmarSenha() {

        const senha = document.getElementById("confirmarSenha");
        const icone = document.getElementById("iconeSenha");

        if (senha.type === "password") {

            senha.type = "text";
            icone.classList.remove("bi-eye");
            icone.classList.add("bi-eye-slash");

        } else {

            senha.type = "password";
            icone.classList.remove("bi-eye-slash");
            icone.classList.add("bi-eye");

        }
    }
</script>
</body>
</html>