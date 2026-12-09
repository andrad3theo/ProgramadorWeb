<?php
include_once("./head.php");
?>
    <div class="container min-vh-100">
        <div class="row my-5">
            <div class="card p-3" style="background-color: #F97316; color: white;">
                <div class="card-body">
                    <h5 class="card-title">Sua voz faz a diferença!</h5>
                    <p class="card-text">Este é um espaço para compartilhar reclamações e sugestões para melhorar a cidade.</p>
                </div>
            </div>
        </div>
        <div class="row d-flex justify-content-around text-center">
            <div class="d-grid gap-2 col-lg-4 col-sm-12 mb-2">
                <a class="btn btn-lg btn-danger" type="button" href="./cadastroReclamacao.php"><i class="fas fa-exclamation-circle"></i> Reclamação</a>
            </div>
            <div class="d-grid gap-2 col-lg-4 col-sm-12 mb-2">
                <a class="btn btn-lg btn-warning text-white" type="button" href="./cadastroSugestao.php"><i class="far fa-comment-alt"></i> Sugestão</a>
            </div>
            <div class="d-grid gap-2 col-lg-4 col-sm-12 mb-2">
                <a class="btn btn-lg btn-success" type="button" href="./acompanharSolicitacoes.php"><i class="far fa-paper-plane"></i> Acompanhar</a>
            </div>
        </div>
        <div class="row my-5">
            <img src="./imagens/banner3.jfif" class="img-fluid" alt="banner">
        </div>
    </div>
    
    <?php include_once("./footer.php") ?>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>