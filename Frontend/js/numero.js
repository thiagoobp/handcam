// =====================
// PARAMETROS DA URL
// =====================
const params = new URLSearchParams(window.location.search);

const NUMERO_ATIVO = params.get("numero") || "0";
const NIVEL = (params.get("nivel") || "facil").trim().toLowerCase();
const MODO = 2; // fixo para números

// =====================
// ELEMENTOS DOM
// =====================
const video = document.getElementById("webcam");
const canvas = document.getElementById("output_canvas");
const ctx = canvas.getContext("2d");
const status = document.getElementById("recognizedGesture");
const titulo = document.getElementById("titulo");
const pontuacaoEl = document.getElementById("pontuacaoNumero");

// =====================
// ESTADO
// =====================
let pontuacao = 0;
let podePontuar = true;
let biblioteca = [];
let ultimoReconhecimento = 0;
let webcamRunning = false;
let camera = null;

// =====================
// TÍTULO
// =====================
if (titulo) {
  titulo.innerText = "Treino do número " + NUMERO_ATIVO;
}

// =====================
// CARREGAR BIBLIOTECA
// =====================
async function carregarBiblioteca() {
  const res = await fetch("data/numeros.json");
  biblioteca = await res.json();
  console.log("✓ Biblioteca carregada:", biblioteca.length);
}

// =====================
// DISTÂNCIA EUCLIDIANA
// =====================
function distancia(v1, v2) {
  let soma = 0;
  for (let i = 0; i < v1.length; i++) {
    soma += (v1[i] - v2[i]) ** 2;
  }
  return Math.sqrt(soma);
}

// =====================
// NORMALIZAÇÃO
// =====================
function normalizar(landmarks) {
  const lm = [];

  const x0 = landmarks[0];
  const y0 = landmarks[1];
  const z0 = landmarks[2];

  const dx = landmarks[27] - x0;
  const dy = landmarks[28] - y0;
  const dz = landmarks[29] - z0;

  const escala = Math.sqrt(dx * dx + dy * dy + dz * dz) || 1;

  for (let i = 0; i < landmarks.length; i += 3) {
    lm.push((landmarks[i] - x0) / escala);
    lm.push((landmarks[i + 1] - y0) / escala);
    lm.push((landmarks[i + 2] - z0) / escala);
  }

  return lm;
}

// =====================
// RECONHECIMENTO
// =====================
function reconhecerNumero(landmarks) {
  const agora = Date.now();
  if (agora - ultimoReconhecimento < 1000) return;

  ultimoReconhecimento = agora;

  const lmNormalizado = normalizar(landmarks);

  let melhorNumero = null;
  let menorDistancia = Infinity;

  for (const amostra of biblioteca) {
    const amostraNormalizada = normalizar(amostra.landmarks);
    const d = distancia(lmNormalizado, amostraNormalizada);

    if (d < menorDistancia) {
      menorDistancia = d;
      melhorNumero = amostra.label;
    }
  }

  if (menorDistancia < 0.6 && melhorNumero !== null) {
    const numeroDetectado = melhorNumero.toString();

    if (podePontuar) {
      podePontuar = false;

      if (numeroDetectado === NUMERO_ATIVO) {
        pontuacao += 10;

        if (pontuacaoEl) {
          pontuacaoEl.textContent = pontuacao;
        }

        status.innerText = "✅ Acertou! Número: " + numeroDetectado;
        status.style.color = "green";

        // =====================
        // SALVAR NO BANCO
        // =====================
fetch("salvarPontos.php", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
    pontos: 10,
    modo: "Numeros"
  })
})
        .then(r => r.json())
        .then(data => console.log("Salvo:", data))
        .catch(err => console.error("Erro:", err));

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

// =====================
// WEBCAM BOTÃO
// =====================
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
    height: 360,
  });

  await camera.start();
});

// =====================
// MEDIAPIPE
// =====================
const hands = new Hands({
  locateFile: (file) =>
    `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`,
});

hands.setOptions({
  maxNumHands: 1,
  modelComplexity: 1,
  minDetectionConfidence: 0.5,
  minTrackingConfidence: 0.5,
  selfieMode: true,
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

    reconhecerNumero(vetor);
  } else {
    status.innerText = "👐 Mão não detectada";
    status.style.color = "black";
  }
});