<?php
session_start();

$cadastroRealizado = $_SESSION["cadastroRealizado"] ?? null;
unset($_SESSION["cadastroRealizado"]);

include_once("./head.php");
require_once __DIR__ . "/../backend/Reclamacao.php";

$reclamacao = new Reclamacao();

// Recupera a reclamação pesquisada

if (isset($_SESSION["reclamacoesFiltradas"])) {

    $reclamacoes = $_SESSION["reclamacoesFiltradas"];

    unset($_SESSION["reclamacoesFiltradas"]);
}
else {
    $reclamacoes = $reclamacao->listarTodos();
}

// Recupera mensagem de erro
$mensagem = $_SESSION["mensagem"] ?? "";
$tema = $_SESSION["tema"] ?? "";

unset($_SESSION["mensagem"], $_SESSION["tema"]);
?>

<div class="container my-5 min-vh-100">
    <div class="row d-flex justify-content-around">
        <h1 class="mb-5 text-success text-center">Acompanhe as solicitações por aqui</h1>
    </div>

    <div class="row d-flex justify-content-around mb-5">
        <form action="../backend/gerenciarReclamacao.php" method="post">
            <fieldset class="row g-3" style="border: 2px lightgrey solid; border-radius: 8px; padding: 20px;">
                <legend class="col-12">Período</legend>
                <div class="col-6">
                    <label for="inicio" class="form-label">Data inicial:</label>
                    <input type="date" class="form-control" id="inicio" name="inicio" required>
                </div>
                <div class="col-6">
                    <label for="fim" class="form-label">Data final:</label>
                    <input type="date" class="form-control" id="fim" name="fim" required>
                </div>
                <div class="col-auto">
                    <input type="submit" class="btn btn-success" id="acao" name="acao" value="Filtrar">
                </div>
            </fieldset>
        </form>
    </div>
    <div class="row d-flex justify-content-around">
        <div class="card p-3">
            <div class="card-body">
                <h3 class="card-title text-success mb-3">Solicitações</h3>
                    <?php if (!empty($mensagem)): ?>

                        <div class="alert alert-<?= $tema ?> alert-dismissible fade show">
                            <?= htmlspecialchars($mensagem) ?>

                            <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
                        </div>

                    <?php endif; ?>
                    <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Assunto</th>
                            <th scope="col">Status</th>
                            <th scope="col">Acompanhar</th>
                            <th scope="col">Cancelar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reclamacoes as $r): ?>
                            <tr>
                            <th scope="row"><?= $r['id_reclamacao'] ?></th>
                            <td scope="row"><?= $r['categoria'] ?></td>
                            <td><?= $r['assunto'] ?></td>
                            <td><?= $r['status'] ?></td>
                            <td>
                                <button class="btn btn-success" type="button" onclick="acompanhar(this)" data-id="<?= $r['id_reclamacao'] ?>" data-protocolo="<?= $r['protocolo'] ?>" data-categoria="<?= $r['categoria'] ?>" data-assunto="<?= $r['assunto'] ?>" data-descricao="<?= $r['descricao'] ?>" data-sugestao="<?= $r['sugestao'] ?>" data-bairro="<?= $r['bairro'] ?>" data-rua="<?= $r['rua'] ?>" data-complemento="<?= $r['complemento'] ?>" data-foto="<?= $r['foto'] ?>" data-inicio="<?= $r['dataInicial'] ?>" data-fim="<?= $r['dataFinal'] ?>" data-status="<?= $r['status'] ?>">
                                    <i class="fas fa-search"></i>
                                </button>
                            </td>
                            <td>
                                <form action="../backend/gerenciarReclamacao.php" method="POST" onsubmit="return confirm('Deseja cancelar esta reclamação?')">
                                    <input type="hidden" name="id"
                                        value="<?= $r['id_reclamacao'] ?>">
                                    <button class="btn btn-danger" type="submit" name="acao" value="Cancelar">
                                        <i class="far fa-times-circle"></i>
                                    </button>
                                </form>
                            </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if (empty($reclamacoes)): ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        Nenhuma solicitação encontrada.
                                    </td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
    
</div>

<?php include_once("./footer.php") ?>

    <!-- Modal Acompanhar -->
    <div class="modal fade" id="modalAcompanhar" tabindex="-1"
        aria-labelledby="tituloModal" aria-hidden="true">

        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text-success" id="tituloModal">
                        Acompanhar solicitação
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <form action="../backend/gerenciarReclamacao.php" method="post">
                    <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-12 mt-4">

                            <h5 class="text-success mb-4">
                                Status
                            </h5>

                            <div id="linhaTempo"></div>

                        </div>
                        
                            <div class="col-md-12">
                                <label class="form-label">Protocolo:</label>
                                <input type="text" id="protocolo" name="protocolo" class="form-control" readonly>
                            </div>

                            <div class="col-md-12">
                                <label for="categoria">Categoria:</label>
                                <select class="form-select" id="categoria" name="categoria">
                                    <option value="Água">Água</option>
                                    <option value="Educação">Educação</option>
                                    <option value="Saúde">Saúde</option>
                                    <option value="Iluminação Pública">Iluminação Pública</option>
                                    <option value="Limpeza Pública">Limpeza Pública</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Assunto:</label>
                                <input type="text" id="assunto" class="form-control" readonly>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Descrição:</label>
                                <input type="text" id="descricao" class="form-control" readonly>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Sugestão:</label>
                                <textarea id="sugestao" class="form-control" rows="3" readonly></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Bairro:</label>
                                <input type="text" id="bairro" class="form-control" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Rua:</label>
                                <input type="text" id="rua" class="form-control" readonly>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Complemento:</label>
                                <input type="text" id="complemento" class="form-control" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Data inicial:</label>
                                <input type="text" id="dataInicial" class="form-control" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Data final:</label>
                                <input type="text" id="dataFinal" class="form-control" readonly>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Foto:</label>
                                <div id="fotoContainer"></div>
                            </div>

                            <div class="mb-3 col-12">
                                <label for="status">Status:</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Enviada">Enviada</option>
                                    <option value="Recebida">Recebida</option>
                                    <option value="Encaminhada">Encaminhada</option>
                                    <option value="Finalizada">Finalizada</option>
                                </select>
                            </div>
     
                    </div>
                              

                </div>

                <div class="modal-footer">
                    <div class="d-grid gap-2">
                        <input type="hidden" id="id" name="id">
                        <input class="btn btn-success" type="submit" id="acao" name="acao" value="Editar">
                    </div>
                </div>
                </form>  
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>         

    <script>
        function atualizarLinhaTempo(status) {

            const etapas = [
                "Enviada",
                "Recebida",
                "Encaminhada",
                "Finalizada"
            ];

            const linhaTempo = document.getElementById("linhaTempo");

            const statusAtual = status.trim().toLowerCase();

            const indiceAtual = etapas.findIndex(
                etapa => etapa.toLowerCase() === statusAtual
            );

            if (indiceAtual === -1) {
                linhaTempo.innerHTML = `
                    <div class="alert alert-warning">
                        Status não identificado: ${status}
                    </div>
                `;
                return;
            }

            let html = "";

            etapas.forEach((etapa, indice) => {

                let icone = "circle";
                let cor = "secondary";
                let texto = "text-muted";

                if (indice < indiceAtual) {
                    icone = "check-circle-fill";
                    cor = "success";
                    texto = "text-success";

                } else if (indice === indiceAtual) {
                    icone = "record-circle";
                    cor = "primary";
                    texto = "text-primary fw-bold";
                }

                html += `
                    <div class="d-flex align-items-stretch gap-3">

                        <div class="d-flex flex-column align-items-center">

                            <i class="fas fa-${icone} text-${cor}"
                            style="font-size: 22px;"></i>

                            ${indice !== etapas.length - 1 ? `
                                <div style="
                                    width: 2px;
                                    height: 45px;
                                    background-color: ${indice < indiceAtual ? '#198754' : '#dee2e6'};
                                "></div>
                            ` : ""}

                        </div>

                        <div class="pb-4">
                            <span class="${texto}">
                                ${etapa}
                            </span>

                            ${indice === indiceAtual ? `
                                <div class="small text-muted">
                                    Etapa atual da solicitação
                                </div>
                            ` : ""}
                        </div>

                    </div>
                `;
            });

            linhaTempo.innerHTML = html;
        }

        function formatarData(data) {
            if (!data) {
                return "Não finalizada";
            }

            const [dataParte, horaParte] = data.split(" ");

            const [ano, mes, dia] = dataParte.split("-");

            return `${dia}/${mes}/${ano} às ${horaParte}`;
        }

        function acompanhar(botao) {

            // Captura os dados do botão clicado
            const dados = botao.dataset;

            // Preenche os campos do modal
            document.getElementById("id").value = dados.id;
            document.getElementById("protocolo").value = dados.protocolo;
            document.getElementById("categoria").value = dados.categoria;
            document.getElementById("assunto").value = dados.assunto;
            document.getElementById("descricao").value = dados.descricao;
            document.getElementById("sugestao").value = dados.sugestao;
            document.getElementById("bairro").value = dados.bairro;
            document.getElementById("rua").value = dados.rua;
            document.getElementById("complemento").value = dados.complemento;
            document.getElementById("dataInicial").value = formatarData(dados.inicio);
            document.getElementById("dataFinal").value = formatarData(dados.fim);
            document.getElementById("status").value = dados.status;
            atualizarLinhaTempo(dados.status);

            // Exibe a foto, caso exista
            const fotoContainer = document.getElementById("fotoContainer");

            if (dados.foto) {
                fotoContainer.innerHTML = `
                    <img src="../backend/${dados.foto}"
                        class="img-fluid rounded"
                        style="max-height: 250px;">
                `;
            } else {
                fotoContainer.innerHTML = "Nenhuma foto disponível.";
            }

            // Abre o modal
            const elemento = document.getElementById("modalAcompanhar");

            const modal = bootstrap.Modal.getOrCreateInstance(elemento);

            modal.show();
        }
    </script>
</body>
</html>