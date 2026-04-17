let pontos = 0;

// =====================
// CARREGAR PONTOS DO BACKEND
// =====================
async function carregarPontos() {
  try {
    const res = await fetch("buscarPontos.php");
    const data = await res.json();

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
// DESBLOQUEIO DE NÍVEIS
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
// SALVAR NÍVEL CORRETAMENTE
// =====================
window.irParaLetras = function(nivel) {
  const nivelLimpo = (nivel || "").trim().toLowerCase();

  const params = new URLSearchParams(window.location.search);
  const modo = params.get("modo") || localStorage.getItem("modo") || 1;

  localStorage.setItem("nivelAtual", nivelLimpo);
  localStorage.setItem("modo", modo);

  window.location.href = "escolhaLetra.php?modo=" + modo + "&nivel=" + nivelLimpo;
}

// =====================
// INICIALIZA
// =====================
carregarPontos();