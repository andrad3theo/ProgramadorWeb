<?php
session_start();

require_once __DIR__ . "/Usuario.php";
require_once __DIR__ . "/Servidor.php";

$usuario = new Usuario();

$servidor = new Servidor();

$acao = $_POST["acao"] ?? "";

// Verificar CPF (incluindo os dígitos verificadores)
function validarCPF(string $cpf): bool {

    if (
        !preg_match('/^\d{11}$/', $cpf) ||
        preg_match('/^(\d)\1{10}$/', $cpf)
    ) {
        return false;
    }

    for ($t = 9; $t <= 10; $t++) {

        $soma = 0;

        for ($i = 0; $i < $t; $i++) {
            $soma += (int) $cpf[$i] * (($t + 1) - $i);
        }

        $digito = (10 * $soma) % 11;
        $digito = ($digito === 10) ? 0 : $digito;

        if ($digito !== (int) $cpf[$t]) {
            return false;
        }
    }

    return true;
}

switch ($acao) {
    case "Cadastrar":
        try {

            // Receber os dados
            $nome = trim($_POST["nome"] ?? "");
            $cpf = preg_replace('/\D/', '', $_POST["cpf"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $senha = $_POST["senha"] ?? "";
            $confirmarSenha = $_POST["confirmarSenha"] ?? "";
            $notificacao = isset($_POST["notificacao"]);

            // Verificar campos obrigatórios
            if (
                $nome === "" ||
                $cpf === "" ||
                $email === "" ||
                $senha === "" ||
                $confirmarSenha === ""
            ) {
                throw new RuntimeException(
                    "Preencha todos os campos obrigatórios."
                );
            }

            // Verificar CPF
            if (!validarCPF($cpf)) {
                throw new RuntimeException("CPF inválido.");
            }

            // Verificar e-mail
            if (
                !filter_var($email, FILTER_VALIDATE_EMAIL) ) {
                throw new RuntimeException("E-mail inválido.");
            }

            // Verificar confirmação da senha
            if (!is_string($confirmarSenha) || $senha !== $confirmarSenha) {
                throw new RuntimeException(
                    "As senhas não correspondem."
                );
            }

            // Verificar se CPF ou e-mail já existem
            if ($usuario->verificarDados($cpf, $email)) {
                throw new RuntimeException(
                    "Este CPF ou e-mail já está cadastrado."
                );
            }

            // Cadastrar usuário
            $ok = $usuario->cadastrar($nome, $cpf, $email, $senha, $notificacao);

            if ($ok) {

                $_SESSION["cadastroRealizado"] = true;
                $_SESSION["mensagem"] = "Usuário cadastrado com sucesso!";
                $_SESSION["tema"] = "success";

                header("Location: ../frontend/login.php");
                exit;
            } else {
            
                $_SESSION["mensagem"] = "Não foi possível realizar o cadastro.";
                $_SESSION["tema"] = "danger";

                header("Location: ../frontend/cadastroUsuario.php");
                exit;
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            // Trata também uma possível duplicidade ocorrida
            // entre a verificação e o INSERT.
            if ($e->getCode() === "23000") {

                $_SESSION["mensagem"] =
                    "CPF ou e-mail já cadastrado.";

            } else {

                $_SESSION["mensagem"] =
                    "Ocorreu um erro ao cadastrar o usuário.";
            }

            $_SESSION["tema"] = "danger";

            header("Location: ../frontend/cadastroUsuario.php");
            exit;

        } catch (Throwable $e) {

            $_SESSION["mensagem"] = $e->getMessage();
            $_SESSION["tema"] = "danger";

            header("Location: ../frontend/cadastroUsuario.php");
            exit;
        }
    case "Entrar":
        try {

            // Receber os dados
            $email = trim($_POST["email"] ?? "");
            $senha = $_POST["senha"] ?? "";
            $tipo = $_POST["tipo"] ?? "";

            if ($tipo === "Comum") {
                // Verificar campos obrigatórios
                if ($email === "" || $senha === "") {
                    throw new RuntimeException(
                        "Preencha o e-mail e a senha."
                    );
                }

                // Verificar formato do e-mail
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new RuntimeException("E-mail inválido.");
                }

                // Buscar usuário pelo e-mail
                $dadosUsuario = $usuario->buscarPorEmail($email);

                // Verificar se o usuário existe e se a senha está correta
                if (
                    !$dadosUsuario ||
                    !password_verify($senha, $dadosUsuario["senha"])
                ) {
                    throw new RuntimeException(
                        "E-mail ou senha incorretos."
                    );
                }

                // Gerar novo ID de sessão por segurança
                session_regenerate_id(true);

                // Armazenar dados do usuário na sessão
                $_SESSION["id_usuario"] = $dadosUsuario["id_usuario"];
                $_SESSION["nome"] = $dadosUsuario["nome"];
                $_SESSION["email"] = $dadosUsuario["email"];
                $_SESSION["tipo"] = $tipo;

                header("Location: ../frontend/index.php");
                exit;
            }
            if ($tipo === "Servidor") {
                // Verificar campos obrigatórios
                if ($email === "" || $senha === "") {
                    throw new RuntimeException(
                        "Preencha o e-mail e a senha."
                    );
                }

                // Verificar formato do e-mail
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new RuntimeException("E-mail inválido.");
                }

                // Buscar usuário pelo e-mail
                $dadosServidor = $servidor->buscarPorEmail($email);

                // Verificar se o usuário existe e se a senha está correta
                if (
                    !$dadosServidor ||
                    !password_verify($senha, $dadosServidor["senha"])
                ) {
                    throw new RuntimeException(
                        "E-mail ou senha incorretos."
                    );
                }

                // Gerar novo ID de sessão por segurança
                session_regenerate_id(true);

                // Armazenar dados do usuário na sessão
                $_SESSION["id_servidor"] = $dadosServidor["id_servidor"];
                $_SESSION["nome"] = $dadosServidor["nome"];
                $_SESSION["email"] = $dadosServidor["email"];
                $_SESSION["tipo"] = $tipo;

                header("Location: ../frontend/indexModerador.php");
                exit;
            }
        } catch (Throwable $e) {

            // Registrar erros inesperados no log
            if (!($e instanceof RuntimeException)) {
                error_log($e->getMessage());
                $_SESSION["mensagem"] =
                    "Ocorreu um erro ao realizar o login.";
            } else {
                $_SESSION["mensagem"] = $e->getMessage();
            }

            $_SESSION["tema"] = "danger";

            header("Location: ../frontend/login.php");
            exit;
        }
        case "Sair":

        // Limpar todas as variáveis da sessão
        $_SESSION = [];

        // Destruir a sessão
        session_destroy();

        // Redirecionar para o login
        header("Location: ../frontend/login.php");
        exit;
    default:

        $_SESSION["mensagem"] = "Ação inválida.";
        $_SESSION["tema"] = "danger";

        header("Location: ../frontend/cadastroUsuario.php");
        exit;
}