let pontos = 0;

// =====================
// CARREGAR PONTOS
// =====================
async function carregarPontos() {
  try {
    const res = await fetch("buscarPontos.php");

    const text = await res.text(); // 🔥 evita crash JSON
    let data;

    try {
      data = JSON.parse(text);
    } catch (e) {
      console.error("Resposta inválida do PHP:", text);
      return;
    }

    if (data.erro) {
      console.error("Erro:", data.erro);
      return;
    }

    pontos = Number(data.pontos) || 0;
    console.log("Pontos do banco:", pontos);

    verificarDesbloqueio();

  } catch (err) {
    console.error("Erro ao buscar pontos:", err);
  }
}

// =====================
// DESBLOQUEIO
// =====================
function verificarDesbloqueio() {
  const btnMedio = document.getElementById("btnMedio");
  const btnDificil = document.getElementById("btnDificil");

  if (!btnMedio || !btnDificil) return;

  btnMedio.disabled = pontos < 100;
  btnMedio.innerText = pontos < 100
    ? "Médio 🔒 (100 pts)"
    : "Médio";

  btnDificil.disabled = pontos < 300;
  btnDificil.innerText = pontos < 300
    ? "Difícil 🔒 (300 pts)"
    : "Difícil";
}

// =====================
// NAVEGAÇÃO POR MODO
// =====================
window.irParaLetras = function(nivel) {
  const nivelLimpo = (nivel || "").trim().toLowerCase();

  const params = new URLSearchParams(window.location.search);

  let modo = params.get("modo") ||
             localStorage.getItem("modo") ||
             "1";

  modo = String(modo); // 🔥 padroniza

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