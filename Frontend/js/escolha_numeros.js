const nivel = (nivelAtual || "facil").trim().toLowerCase();

// números por dificuldade
const niveis = {
  facil: ["0", "1", "2", "3", "5"],
  medio: ["4", "6", "7"],
  dificil: ["8", "9"]
};

// segurança
if (!niveis[nivel]) {
  console.warn("Nível inválido, usando fácil");
}

// 🔓 desbloqueio (20 pontos = 1 número) baseado no modo Números
let numerosLiberados = Math.floor(pontosNumeroModo / 20);

const container = document.getElementById("letras");
container.innerHTML = "";

// criar botões
niveis[nivel].forEach((numero, index) => {
  const btn = document.createElement("button");
  btn.innerText = numero;

  // 🔒 bloqueio por pontos do modo número
  if (index > numerosLiberados) {
    btn.disabled = true;
    btn.style.opacity = "0.5";
  }

  btn.onclick = () => {
    localStorage.setItem("numeroEscolhido", numero);
    localStorage.setItem("nivelAtual", nivel);
    window.location.href =
      "reconhecimentoNumero.php?numero=" + numero;
  };

  container.appendChild(btn);
});