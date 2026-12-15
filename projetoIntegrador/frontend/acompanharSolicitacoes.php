<?php
session_start();

$cadastroRealizado = $_SESSION["cadastroRealizado"] ?? null;
unset($_SESSION["cadastroRealizado"]);

include_once("./head.php");
require_once __DIR__ . "/../backend/Reclamacao.php";

$reclamacao = new Reclamacao();

// Recupera a reclamação pesquisada
$reclamacoes = [];

if (isset($_SESSION["reclamacaoPesquisada"])) {

    $reclamacoes[] = $_SESSION["reclamacaoPesquisada"];

    unset($_SESSION["reclamacaoPesquisada"]);
}

// Recupera mensagem de erro
$mensagem = $_SESSION["mensagem"] ?? "";
$tema = $_SESSION["tema"] ?? "";

unset($_SESSION["mensagem"], $_SESSION["tema"]);
?>

<div class="container my-5 min-vh-100">
    <div class="row d-flex justify-content-around">
        <h1 class="mb-5 text-success text-center">Acompanhe suas solicitações por aqui</h1>
    </div>

    <div class="row d-flex justify-content-around mb-5">
        <form action="../backend/gerenciarReclamacao.php" method="post">
            <fieldset class="row g-3" style="border: 2px lightgrey solid; border-radius: 8px; padding: 20px;">
                <legend class="col-12">Solicitação anônima</legend>
                <div class="col-6">
                    <label for="protocolo" class="form-label">Protocolo:</label>
                    <input type="text" class="form-control" id="protocolo" name="protocolo" autofocus required>
                </div>
                <div class="col-6">
                    <label for="senha" class="form-label">Senha:</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="senha" name="senha" required>
                        <button
                            class="btn btn-outline-secondary"
                            type="button"
                            onclick="mostrarSenha()"
                            aria-label="Mostrar senha">
                            <i class="bi bi-eye" id="iconeSenha"></i>
                        </button>
                    </div>
                </div>
                <div class="col-auto">
                    <input type="submit" class="btn btn-success" id="acao" name="acao" value="Pesquisar">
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
                                <button class="btn btn-success" type="button" onclick="acompanhar(this)" data-protocolo="<?= $r['protocolo'] ?>" data-categoria="<?= $r['categoria'] ?>" data-assunto="<?= $r['assunto'] ?>" data-sugestao="<?= $r['sugestao'] ?>" data-bairro="<?= $r['bairro'] ?>" data-rua="<?= $r['rua'] ?>" data-complemento="<?= $r['complemento'] ?>" data-foto="<?= $r['foto'] ?>" data-inicio="<?= $r['dataInicial'] ?>" data-fim="<?= $r['dataFinal'] ?>" data-status="<?= $r['status'] ?>">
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

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-12 mt-4">

                            <h5 class="text-success mb-4">
                                Status
                            </h5>

                            <div id="linhaTempo"></div>

                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Protocolo</label>
                            <input type="text" id="protocolo" class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Categoria</label>
                            <input type="text" id="categoria" class="form-control" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Assunto</label>
                            <input type="text" id="assunto" class="form-control" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Sugestão</label>
                            <textarea id="sugestao" class="form-control" rows="3" readonly></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Bairro</label>
                            <input type="text" id="bairro" class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Rua</label>
                            <input type="text" id="rua" class="form-control" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Complemento</label>
                            <input type="text" id="complemento" class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Data inicial</label>
                            <input type="text" id="inicio" class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Data final</label>
                            <input type="text" id="fim" class="form-control" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Foto</label>
                            <div id="fotoContainer"></div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Fechar
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal de confirmação do cadastro -->
    <div class="modal fade" id="modalCadastro" tabindex="-1"
        aria-labelledby="tituloModalCadastro" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="tituloModalCadastro">
                        Solicitação cadastrada!
                    </h5>
                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <p>
                        Sua reclamação foi registrada com sucesso.
                        Guarde os dados abaixo para acompanhar sua solicitação.
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Protocolo:</label>
                        <input type="text" id="protocoloGerado"
                            class="form-control" readonly
                            value="<?= htmlspecialchars($cadastroRealizado['protocolo'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Senha:</label>
                        <input type="text" id="senhaGerada"
                            class="form-control" readonly
                            value="<?= htmlspecialchars($cadastroRealizado['senha'] ?? '') ?>">
                    </div>

                    <div class="alert alert-warning mb-0">
                        <strong>Atenção!</strong> Anote ou salve seu protocolo e sua senha.
                        Eles serão necessários para consultar sua reclamação.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success"
                        onclick="copiarDados()">
                        Copiar dados
                    </button>

                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Fechar
                    </button>
                </div>

            </div>
        </div>
    </div>

    <?php include_once("./footer.php") ?>

    <?php if ($cadastroRealizado): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modalElemento = document.getElementById("modalCadastro");
            const modal = new bootstrap.Modal(modalElemento);
            modal.show();
        });

        function copiarDados() {
            const protocolo = document.getElementById("protocoloGerado").value;
            const senha = document.getElementById("senhaGerada").value;

            const dados = `Protocolo: ${protocolo}\nSenha: ${senha}`;

            navigator.clipboard.writeText(dados)
                .then(() => alert("Protocolo e senha copiados!"))
                .catch(() => alert("Não foi possível copiar os dados."));
        }
    </script>
    <?php endif; ?>                           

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

        function acompanhar(botao) {

            // Captura os dados do botão clicado
            const dados = botao.dataset;

            // Preenche os campos do modal
            document.getElementById("protocolo").value = dados.protocolo;
            document.getElementById("categoria").value = dados.categoria;
            document.getElementById("assunto").value = dados.assunto;
            document.getElementById("sugestao").value = dados.sugestao;
            document.getElementById("bairro").value = dados.bairro;
            document.getElementById("rua").value = dados.rua;
            document.getElementById("complemento").value = dados.complemento;
            document.getElementById("inicio").value = dados.inicio;
            document.getElementById("fim").value = dados.fim;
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