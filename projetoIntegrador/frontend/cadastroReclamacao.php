<?php
include_once("./head.php");
?>

<div class="container my-5">
    <div class="card p-3">
        <div class="card-body">
            <div class="row d-flex justify-content-around">
                <h3 class="card-title text-danger text-center col-12">Queremos ouvir você!</h3>
                <form action="../backend/gerenciarReclamacao.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3 col-12">
                        <label for="categoria">Categoria:</label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option selected>Escolha uma opção</option>
                            <option value="Água">Água</option>
                            <option value="Educação">Educação</option>
                            <option value="Saúde">Saúde</option>
                            <option value="Iluminação Pública">Iluminação Pública</option>
                            <option value="Limpeza Pública">Limpeza Pública</option>
                        </select>
                    </div>
                    <div class="mb-3 col-12">
                        <label for="assunto" class="form-label">Assunto:</label>
                        <input type="text" class="form-control" id="assunto" name="assunto">
                    </div>
                    <div class="mb-3 col-12">
                        <label for="descricao" class="form-label">Descrição:</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Detalhe sua reclamação"></textarea>
                    </div>
                    <div class="mb-3 col-12">
                        <label for="sugestao" class="form-label">Sugestão:</label>
                        <textarea class="form-control" id="sugestao" name="sugestao" rows="3" placeholder="Nos dê uma sugestão de solução para o seu problema (opcional)"></textarea>
                    </div>
                    <div class="mb-3 col-12">
                        <fieldset style="border: 2px lightgrey solid; border-radius: 8px; padding: 20px;">
                            <legend>Endereço</legend>
                            <div class="mb-3 col-12">
                                <label for="bairro" class="form-label">Bairro:</label>
                                <input type="text" class="form-control" id="bairro" name="bairro">
                            </div>
                            <div class="mb-3 col-12">
                                <label for="rua" class="form-label">Rua:</label>
                                <input type="text" class="form-control" id="rua" name="rua">
                            </div>
                            <div class="mb-3 col-12">
                                <label for="complemento" class="form-label">Complemento:</label>
                                <textarea class="form-control" id="complemento" name="complemento"></textarea>
                            </div>
                        </fieldset>
                    </div>
                    <div class="mb-3 col-12">
                        <label for="foto" class="form-label">Foto:</label>
                        <input class="form-control" type="file" id="foto" name="foto">
                    </div>
                    <div class="mb-3 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo" id="Anônima" value="Anônima" checked>
                            <label class="form-check-label" for="Anônima">
                                Reclamação anônima
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo" id="Identificada" value="Identificada">
                            <label class="form-check-label" for="Identificada">
                                Reclamação identificada
                            </label>
                            <div class="form-text">Necessário realizar login</div>
                        </div>
                    </div>
                    <div class="mb-3 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="Termos" required>
                            <label class="form-check-label" for="Concordo">
                                Concordo com os Termos de Uso e com a Política de Privacidade.
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="Veracidade" required>
                            <label class="form-check-label" for="Confirmo">
                                Confirmo que todas as informações registradas são verdadeiras.
                            </label>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <input class="btn btn-danger" type="submit" id="acao" name="acao" value="Cadastrar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once("./footer.php") ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

</body>
</html>