<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Integrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="./css/acessibilidade.css">
</head>
<body class="bg-light">
    <header>
        <nav class="navbar sticky-top navbar-expand-lg" style="background-color: #E6F4EA;">
            <div class="container-fluid">
                <a class="navbar-brand" href="./index.php"><img src="./imagens/logo_voz_cidada.png" alt="logo" width="30" height="24"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <?php if(isset($_SESSION['id_usuario']) || isset($_SESSION['id_servidor'])) { ?>
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <?php if($_SESSION['tipo'] === "Comum") { ?>
                            <li class="nav-item">
                                <a class="nav-link" href="./index.php" aria-label="Início">Início</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="./acompanharSolicitacoes.php" aria-label="Acompanhar solicitações">Acompanhar Solicitações</a>
                            </li>
                        <?php } ?>
                        <?php if($_SESSION['tipo'] === "Servidor") { ?>
                            <li class="nav-item">
                                <a class="nav-link" href="./indexModerador.php" aria-label="Início">Início</a>
                            </li>
                        <?php } ?>
                    </ul>
                    <?php } else { ?>
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="./index.php" aria-label="Início">Início</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="./acompanharSolicitacoes.php" aria-label="Acompanhar solicitações">Acompanhar Solicitações</a>
                            </li>
                        </ul>
                    <?php } ?>

                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item mx-1">
                            <button type="button" class="nav-link" id="diminuirFonte"
                                aria-label="Diminuir tamanho da fonte" title="Diminuir fonte">
                                A-
                            </button>
                        </li>

                        <li class="nav-item mx-1">
                            <button type="button" class="nav-link" id="aumentarFonte"
                                aria-label="Aumentar tamanho da fonte" title="Aumentar fonte">
                                A+
                            </button>
                        </li>

                        <li class="nav-item mx-1">
                            <button type="button" class="nav-link" id="alternarContraste"
                                aria-label="Ativar ou desativar alto contraste"
                                aria-pressed="false" title="Alto contraste">
                                <i class="fas fa-circle-half-stroke"></i>
                            </button>
                        </li>

                        <li class="nav-item mx-1">
                            <button type="button" class="nav-link" id="restaurarAcessibilidade"
                                aria-label="Restaurar configurações de acessibilidade"
                                title="Restaurar configurações">
                                <i class="fas fa-rotate-left"></i>
                            </button>
                        </li>

                        <?php if(isset($_SESSION['id_usuario']) || isset($_SESSION['id_servidor'])) { ?>

                        <li class="nav-item dropdown mx-1">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i>
                                <?php echo $_SESSION['nome']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="editarUsuario.php" aria-label="Perfil">Perfil</a></li>
                                <li>
                                    <form action="../backend/gerenciarUsuario.php" method="post">
                                        <button type="submit" class="dropdown-item" name="acao" value="Sair" aria-label="Sair">
                                            Sair
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                        <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="./login.php" aria-label="Entrar">Entrar</a>
                        </li>
                        <?php } ?>
                    </ul>
                    
                </div>
            </div>
        </nav>
    </header>