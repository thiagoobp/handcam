const params = new URLSearchParams(window.location.search);

let nivel = (params.get("nivel") || "facil")
  .trim()
  .toLowerCase();

// 🔢 Números por dificuldade
const niveis = {
  facil: ["0", "1", "2", "3", "5"],
  medio: ["4", "6", "7"],
  dificil: ["8", "9"]
};

// fallback seguro
if (!niveis[nivel]) {
  console.warn("Nível inválido, voltando para fácil");
  nivel = "facil";
}

// 🎯 título dinâmico
document.getElementById("tituloNivel").innerText =
  "Escolha um número (" + nivel.toUpperCase() + ")";

const container = document.getElementById("letras");

container.innerHTML = "";

// 🔥 cria botões
niveis[nivel].forEach(numero => {
  const btn = document.createElement("button");
  btn.innerText = numero;

  btn.onclick = () => {
    localStorage.setItem("numeroEscolhido", numero);
    localStorage.setItem("nivelAtual", nivel);

    window.location.href = "reconhecimentoNumero.php?numero=" + numero;
  };

  container.appendChild(btn);
});