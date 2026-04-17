const params = new URLSearchParams(window.location.search);
let nivel = (params.get("nivel") || "facil").trim().toLowerCase();

const niveis = {
  facil: ["A", "B", "C", "I", "L", "O"],
  medio: ["D", "E", "F", "M", "N", "T", "U", "V", "Y"],
  dificil: ["G", "H", "K", "R", "S", "X", "Z"]
};

if (!niveis[nivel]) {
  console.warn("Nível inválido, voltando para fácil");
  nivel = "facil";
}

document.getElementById("tituloNivel").innerText =
  "Escolha uma letra (" + nivel.toUpperCase() + ")";

const container = document.getElementById("letras");

niveis[nivel].forEach(letra => {
  const btn = document.createElement("button");
  btn.innerText = letra;

  btn.onclick = () => {
    localStorage.setItem("letraEscolhida", letra);
    localStorage.setItem("nivelAtual", nivel);

    window.location.href = "reconhecimentoLetra.php";
  };

  container.appendChild(btn);
});