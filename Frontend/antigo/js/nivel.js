let pontos = 0;
let modo = "alfabeto";
let nivelAtual = "facil";

// =====================
// INIT
// =====================
document.addEventListener("DOMContentLoaded", () => {

  const urlParams = new URLSearchParams(window.location.search);

  // 🔥 pega modo da URL ou fallback
  modo = urlParams.get("modo") || "alfabeto";

  // 🔥 salva modo global
  localStorage.setItem("modoAtual", modo);

  // 🔥 pega nível salvo
  nivelAtual = localStorage.getItem("nivelAtual") || "facil";

  console.log("Modo:", modo);
  console.log("Nivel:", nivelAtual);

  carregarPontos();
  verificarDesbloqueio();
});

// =====================
// CARREGAR PONTOS
// =====================
async function carregarPontos() {
  try {
    const res = await fetch("buscarPontos.php");
    const data = await res.json();

    pontos = Number(data.pontos) || 0;

    console.log("⭐ pontos carregados:", pontos);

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

  // 🔒 regras de desbloqueio
  btnMedio.disabled = pontos < 100;
  btnDificil.disabled = pontos < 300;

  btnMedio.innerText = pontos < 100
    ? "Médio 🔒 (100 pts)"
    : "Médio";

  btnDificil.innerText = pontos < 300
    ? "Difícil 🔒 (300 pts)"
    : "Difícil";
}

// =====================
// IR PARA LETRAS
// =====================
window.irParaLetras = function(nivel) {

  const nivelLimpo = (nivel || "facil").toLowerCase();

  localStorage.setItem("nivelAtual", nivelLimpo);
  localStorage.setItem("modoAtual", modo);

  console.log("🚀 indo para letras:", {
    modo,
    nivelLimpo
  });

  window.location.href = "escolhaLetra.php?nivel=" + nivelLimpo;
};

// =====================
// FUNÇÃO OPCIONAL (caso queira usar aqui)
// =====================
function ganharPontos(valor) {
  pontos += valor;
  console.log("⭐ pontos atual:", pontos);
}