// =====================
// ELEMENTOS PRINCIPAIS
// =====================
const video = document.getElementById("webcam");
const canvas = document.getElementById("output_canvas");
const ctx = canvas ? canvas.getContext("2d") : null;

// Só roda se tudo existir
if (video && canvas && ctx) {

  const status = document.getElementById("recognizedGesture");

  let pontuacaoAlfabeto = 0;
  let podePontuar = true;

  // ====== ESTADO ======
  let pontos = Number(localStorage.getItem("pontos")) || 0;

  // ====== LETRA ATIVA ======
  const LETRA_ATIVA = localStorage.getItem("letraEscolhida") || '-';
  document.getElementById('titulo').innerText =
    `Treino da letra ${LETRA_ATIVA}`;

  // ====== GANHO DE PONTOS LOCAL ======
  function adicionarPontos() {
    let nivelAtual = localStorage.getItem("nivelAtual");

    if (nivelAtual === "facil") pontos += 5;
    else if (nivelAtual === "medio") pontos += 10;
    else if (nivelAtual === "dificil") pontos += 20;
    else pontos += 10;

    localStorage.setItem("pontos", pontos);
  }

  // ====== 🔥 BACKEND ======
function salvarPontosBackend(pontosGanhos) {

  const modoAtual = localStorage.getItem("modoAtual") || "alfabeto";
  const nivelAtual = localStorage.getItem("nivelAtual") || "facil";

  console.log("🔥 Enviando:", {
    pontos: pontosGanhos,
    modo: modoAtual,
    dificuldade: nivelAtual
  });

  fetch("salvarPontos.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({
      pontos: pontosGanhos,
      modo: modoAtual,
      dificuldade: nivelAtual
    })
  })
  .then(res => res.text())
  .then(res => console.log("Resposta PHP:", res))
  .catch(err => console.error(err));
}

  // ====== BIBLIOTECA ======
  let biblioteca = [];

  async function carregarBiblioteca() {
    const res = await fetch("data/letras.json");
    biblioteca = await res.json();
    console.log("✓ Biblioteca carregada:", biblioteca.length);
  }

  // ====== FUNÇÕES ======
  function distancia(v1, v2) {
    let soma = 0;
    for (let i = 0; i < v1.length; i++) {
      soma += (v1[i] - v2[i]) ** 2;
    }
    return Math.sqrt(soma);
  }

  function normalizar(landmarks) {
    const lm = [];
    const x0 = landmarks[0], y0 = landmarks[1], z0 = landmarks[2];

    const dx = landmarks[27] - x0;
    const dy = landmarks[28] - y0;
    const dz = landmarks[29] - z0;

    const escala = Math.sqrt(dx*dx + dy*dy + dz*dz) || 1;

    for (let i = 0; i < landmarks.length; i += 3) {
      lm.push((landmarks[i] - x0)/escala);
      lm.push((landmarks[i+1] - y0)/escala);
      lm.push((landmarks[i+2] - z0)/escala);
    }

    return lm;
  }

  // ====== RECONHECIMENTO ======
  let ultimoReconhecimento = 0;

  function reconhecerLetra(landmarks) {
    const agora = Date.now();
    if (agora - ultimoReconhecimento < 1000) return;
    ultimoReconhecimento = agora;

    const lmNormalizado = normalizar(landmarks);

    let melhorLetra = null;
    let menorDistancia = Infinity;

    for (const amostra of biblioteca) {
      const amostraNormalizada = normalizar(amostra.landmarks);
      const d = distancia(lmNormalizado, amostraNormalizada);

      if (d < menorDistancia) {
        menorDistancia = d;
        melhorLetra = amostra.label;
      }
    }

if (menorDistancia < 0.6 && melhorLetra) {
  const letra = melhorLetra.toUpperCase();

  if (podePontuar) {
    podePontuar = false;

    if (letra === LETRA_ATIVA) {

      pontuacaoAlfabeto += 10;
      adicionarPontos();
      salvarPontosBackend(10); // ✅ SÓ UMA VEZ

      document.getElementById('pontuacaoAlfabeto').textContent =
        pontuacaoAlfabeto;

      status.innerText = "✅ Acertou! Letra " + letra;
      status.style.color = "green";

    } else {

      status.innerText = "❌ Tente novamente";
      status.style.color = "red";

    }

    setTimeout(() => {
      podePontuar = true;
    }, 2000);
  }
}

  }
  // ====== MEDIAPIPE ======
  const hands = new Hands({
    locateFile: (file) =>
      `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`
  });

  hands.setOptions({
    maxNumHands: 1,
    modelComplexity: 1,
    minDetectionConfidence: 0.5,
    minTrackingConfidence: 0.5,
    selfieMode: true
  });

  hands.onResults((results) => {
    if (!video.videoWidth || !video.videoHeight) return;

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    ctx.save();
    ctx.scale(-1, 1);
    ctx.drawImage(video, -canvas.width, 0, canvas.width, canvas.height);
    ctx.restore();

    if (results.multiHandLandmarks?.length > 0) {
      const lm = results.multiHandLandmarks[0];
      const vetor = [];

      for (const p of lm) {
        vetor.push(p.x, p.y, p.z);
      }

      reconhecerLetra(vetor);
    } else {
      status.innerText = "👐 Mão não detectada";
    }
  });

  // ====== WEBCAM ======
  let webcamRunning = false;
  let camera = null;

  document.getElementById("webcamButton").addEventListener("click", async () => {

    const botao = document.getElementById("webcamButton");

    if (webcamRunning) {
      webcamRunning = false;
      camera?.stop();
      botao.innerText = "ATIVAR WEBCAM";
      return;
    }

    webcamRunning = true;
    botao.innerText = "DESATIVAR WEBCAM";

    await carregarBiblioteca();

    camera = new Camera(video, {
      onFrame: async () => {
        await hands.send({ image: video });
      },
      width: 480,
      height: 360
    });

    await camera.start();
  });
}