let pontos = {};

// =====================
// PEGAR MODO CORRETO (ESSENCIAL)
// =====================
function getModo() {
  const urlModo = new URLSearchParams(window.location.search).get("modo");
  const localModo = localStorage.getItem("modo");

  return String(urlModo || localModo || "1");
}

// =====================
// CARREGAR PONTOS
// =====================
async function carregarPontos() {
  try {
    const res = await fetch("buscarPontos.php");
    const text = await res.text();

    let data;
    try {
      data = JSON.parse(text);
    } catch (e) {
      console.error("Resposta inválida:", text);
      return;
    }

    if (data.erro) {
      console.error("Erro:", data.erro);
      return;
    }

    pontos = data;  // Agora `pontos` é um objeto

    console.log("Pontos:", pontos);

    verificarDesbloqueio();
  } catch (err) {
    console.error("Erro fetch:", err);
  }
}
// =====================
// DESBLOQUEIO (CORRIGIDO)
// =====================
// =====================
// DESBLOQUEIO (CORRIGIDO)
// =====================
function verificarDesbloqueio() {
  const btnMedio = document.getElementById("btnMedio");
  const btnDificil = document.getElementById("btnDificil");

  if (!btnMedio || !btnDificil) return;

  const modo = getModo();  // Obtém o modo selecionado
  const pontosModo = Number(pontos?.[modo] ?? 0);  // Acessa os pontos para o modo correto

  // Define as condições de desbloqueio por modo
  let liberarMedio, liberarDificil;

  if (modo == 1) {  // Modo 1 (Alfabeto)
    liberarMedio = pontosModo >= 120;
    liberarDificil = pontosModo >= 300;
  } else if (modo == 2) {  // Modo 2 (Números)
    liberarMedio = pontosModo >= 100;
    liberarDificil = pontosModo >= 190;
  }

  // Atualiza o estado dos botões
  btnMedio.disabled = !liberarMedio;
  btnMedio.innerText = liberarMedio
    ? "Médio"
    : `Médio 🔒 (${Math.max(0, modo == 1 ? 120 - pontosModo : 100 - pontosModo)} pts restantes)`;

  btnMedio.onclick = liberarMedio
    ? () => irParaLetras("medio")
    : () => alert("Complete os pontos do nível fácil primeiro!");

  // Difícil
  btnDificil.disabled = !liberarDificil;
  btnDificil.innerText = liberarDificil
    ? "Difícil"
    : `Difícil 🔒 (${Math.max(0, modo == 1 ? 300 - pontosModo : 190 - pontosModo)} pts restantes)`;

  btnDificil.onclick = liberarDificil
    ? () => irParaLetras("dificil")
    : () => alert("Complete o nível médio primeiro!");
}

// =====================
// NAVEGAÇÃO (CORRIGIDA)
// =====================
window.irParaLetras = function(nivel) {
  const nivelLimpo = (nivel || "").trim().toLowerCase();

  const modo = getModo();

  localStorage.setItem("nivelAtual", nivelLimpo);
  localStorage.setItem("modo", modo);

  if (modo === "1") {
    window.location.href =
      "escolhaLetra.php?modo=1&nivel=" + nivelLimpo;

  } else if (modo === "2") {
    window.location.href =
      "escolhaNumero.php?modo=2&nivel=" + nivelLimpo;

  } else {
    console.warn("Modo desconhecido:", modo);
  }
};

// =====================
// INIT
// =====================
carregarPontos();