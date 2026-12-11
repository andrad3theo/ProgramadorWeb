<?php
session_start();

require_once __DIR__ . "/Reclamacao.php";

$reclamacao = new Reclamacao();

$acao = $_POST["acao"] ?? "";

switch ($acao) {

    case "Cadastrar":

        $categoria = $_POST["categoria"];
        $assunto = $_POST["assunto"];
        $descricao = $_POST["descricao"];
        $sugestao = $_POST["sugestao"];
        $bairro = $_POST["bairro"];
        $rua = $_POST["rua"];
        $complemento = $_POST["complemento"];

        $ok = $reclamacao->cadastrar(
            $categoria,
            $assunto,
            $descricao,
            $sugestao,
            $bairro,
            $rua,
            $complemento
        );

        if ($ok) {
            $_SESSION["cadastroRealizado"] = $ok;
            $_SESSION["mensagem"] = "";

        }
        else {
            $_SESSION["mensagem"] = "Não foi possível realizar o cadastro.";
            $_SESSION["tema"] = "danger";
        }

        header("Location: ../frontend/acompanharSolicitacoes.php");
        exit;


    case "Cancelar":

        $id = $_POST["id"];

        $reclamacao->cancelar($id);

        header("Location: ../frontend/acompanharSolicitacoes.php");
        exit;

    case "Pesquisar":

        $protocolo = $_POST["protocolo"] ?? "";
        $senha = $_POST["senha"] ?? "";

        $resultado = $reclamacao->pesquisar($protocolo, $senha);

        if ($resultado) {

            $_SESSION["reclamacaoPesquisada"] = $resultado;
            $_SESSION["mensagem"] = "";

        } else {

            unset($_SESSION["reclamacaoPesquisada"]);

            $_SESSION["mensagem"] = "Protocolo ou senha inválidos.";
            $_SESSION["tema"] = "danger";

        }

        header("Location: ../frontend/acompanharSolicitacoes.php");
        exit;

    case "Filtrar":
        $inicio = $_POST["inicio"] ?? "";
        $fim = $_POST["fim"] ?? "";

        if ($inicio > $fim) {

            $_SESSION["mensagem"] = "A data inicial não pode ser maior que a data final.";
            $_SESSION["tema"] = "danger";

            header("Location: ../frontend/indexModerador.php");
            exit;
        }

        $resultado = $reclamacao->filtrar($inicio, $fim);

        // Armazena os resultados, mesmo quando estiverem vazios
        $_SESSION["reclamacoesFiltradas"] = $resultado;

        if (empty($resultado)) {

            $_SESSION["mensagem"] = "Nenhuma solicitação encontrada.";
            $_SESSION["tema"] = "warning";

        } else {

            unset($_SESSION["mensagem"], $_SESSION["tema"]);

        }

        header("Location: ../frontend/indexModerador.php");
        exit;

    case "Editar":
        $id = $_POST["id"] ?? "";
        $status = $_POST["status"] ?? "";
        $categoria = $_POST["categoria"] ?? "";
        
        $ok = $reclamacao->editar($id, $status, $categoria);

        if ($ok) {
            $_SESSION["mensagem"] = "Atualização realizada com sucesso.";
            $_SESSION["tema"] = "success";
        }
        else {
            $_SESSION["mensagem"] = "Não foi possível realizar o a atualização.";
            $_SESSION["tema"] = "danger";
        }

        header("Location: ../frontend/indexModerador.php");
        exit;

    default:

        $_SESSION["mensagem"] = "Ação inválida.";

        header("Location: ../frontend/acompanharSolicitacoes.php");
        exit;
}

