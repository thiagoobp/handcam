const nivel = (nivelAtual || "facil").trim().toLowerCase();

const niveis = {
  facil: ["A", "B", "C", "I", "L", "O"],
  medio: ["D", "E", "F", "M", "N", "T", "U", "V", "Y"],
  dificil: ["G", "H", "K", "R", "S", "X", "Z"]
};

// 20 pontos = 1 letra desbloqueada
let letrasLiberadas = Math.floor(pontosUsuario / 20);

const container = document.getElementById("letras");

niveis[nivel].forEach((letra, index) => {
  const btn = document.createElement("button");
  btn.innerText = letra;

  // Bloqueia letras não desbloqueadas
  if (index > letrasLiberadas) {
    btn.disabled = true;
    btn.style.opacity = "0.5";
  }

  btn.onclick = () => {
    localStorage.setItem("letraEscolhida", letra);
    localStorage.setItem("nivelAtual", nivel);

    // Redireciona para a página de reconhecimento da letra
    window.location.href = "reconhecimentoLetra.php";
  };

  container.appendChild(btn);
});