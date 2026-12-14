const html = document.documentElement;
const body = document.body;

const diminuirFonte = document.getElementById("diminuirFonte");
const aumentarFonte = document.getElementById("aumentarFonte");
const alternarContraste = document.getElementById("alternarContraste");
const restaurar = document.getElementById("restaurarAcessibilidade");

// Recupera as preferências salvas
let tamanhoFonte = Number(localStorage.getItem("tamanhoFonte")) || 100;

let altoContraste = localStorage.getItem("altoContraste") === "true";

// Aplica o tamanho da fonte
function aplicarFonte() {
    html.style.fontSize = `${tamanhoFonte}%`;
    localStorage.setItem("tamanhoFonte", tamanhoFonte);
}

// Aplica o contraste
function aplicarContraste() {
    body.classList.toggle("alto-contraste", altoContraste);

    alternarContraste.setAttribute(
        "aria-pressed",
        String(altoContraste)
    );

    localStorage.setItem("altoContraste", altoContraste);
}

// Aumentar fonte
aumentarFonte.addEventListener("click", () => {
    if (tamanhoFonte < 150) {
        tamanhoFonte += 10;
        aplicarFonte();
    }
});

// Diminuir fonte
diminuirFonte.addEventListener("click", () => {
    if (tamanhoFonte > 80) {
        tamanhoFonte -= 10;
        aplicarFonte();
    }
});

// Alternar contraste
alternarContraste.addEventListener("click", () => {
    altoContraste = !altoContraste;
    aplicarContraste();
});

// Restaurar configurações
restaurar.addEventListener("click", () => {
    tamanhoFonte = 100;
    altoContraste = false;

    aplicarFonte();
    aplicarContraste();
});

// Inicialização
aplicarFonte();
aplicarContraste();