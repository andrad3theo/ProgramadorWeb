<?php
include_once("./head.php");
?>

<div class="container my-5">
    <div class="card p-3">
        <div class="card-body">
            <div class="row d-flex justify-content-around">
                <h3 class="card-title text-warning text-center col-12">Como podemos melhorar?</h3>
                <form action="gerenciarSugestao.php" method="post">
                    <div class="mb-3 col-12">
                        <label for="categoria">Categoria:</label>
                        <select class="form-select" id="categoria" required>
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
                        <input type="text" class="form-control" id="assunto" name="assunto" required>
                    </div>
                    <div class="mb-3 col-12">
                        <label for="sugestao" class="form-label">Sugestão:</label>
                        <textarea class="form-control" id="sugestao" name="sugestao" rows="3" placeholder="Nos dê uma sugestão de melhoria para os nossos serviços"></textarea>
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
                        <label for="fotos" class="form-label">Fotos:</label>
                        <input class="form-control" type="file" id="fotos" name="fotos">
                    </div>
                    <div class="mb-3 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo" id="anonima" checked>
                            <label class="form-check-label" for="anonima">
                                Sugestão anônima
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo" id="identificada">
                            <label class="form-check-label" for="identificada">
                                Sugestão identificada
                            </label>
                            <div class="form-text">Necessário realizar login</div>
                        </div>
                    </div>
                    <div class="mb-3 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="true" id="concordo" name="concordo" required>
                            <label class="form-check-label" for="concordo">
                                Concordo com os Termos de Uso e com a Política de Privacidade.
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="true" id="confirmo" name="confirmo" required>
                            <label class="form-check-label" for="confirmo">
                                Confirmo que todas as informações registradas são verdadeiras.
                            </label>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <input class="btn btn-warning text-white" type="submit" id="acao" value="Cadastrar">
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