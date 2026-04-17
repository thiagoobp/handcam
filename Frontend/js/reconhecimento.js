// =====================
// ELEMENTOS
// =====================
const video = document.getElementById("webcam");
const canvas = document.getElementById("output_canvas");
const ctx = canvas.getContext("2d");
const status = document.getElementById("recognizedGesture");

// Pontuação e Configuração
let pontuacaoPerguntas = 0;
let pontuacaoAlfabeto = 0;
const alunoId = "thiago_teste"; // ID para o controle de sessão no Backend

// Biblioteca de gestos
let biblioteca = [];

// Estado
let modo = "pergunta"; 
let podeResponder = true;
let verificandoResposta = false;
let ultimoReconhecimento = 0;
let webcamRunning = false;
let camera = null;

// =====================
// CARREGAR BIBLIOTECA
// =====================
async function carregarBiblioteca() {
    try {
        const res = await fetch("data/biblioteca.json");
        biblioteca = await res.json();
        console.log("✓ Biblioteca carregada:", biblioteca.length);
    } catch (e) {
        console.error("❌ Erro ao carregar biblioteca:", e);
    }
}

// =====================
// LÓGICA DE RECONHECIMENTO (Matemática)
// =====================
function distancia(v1, v2) {
    let soma = 0;
    for (let i = 0; i < v1.length; i++) soma += (v1[i] - v2[i]) ** 2;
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

// =====================
// RECONHECER SINAL
// =====================
function reconhecerLetra(landmarks) {
    // 1. Trava mestre: se já estivermos processando uma resposta, sai imediatamente
    if (verificandoResposta || !podeResponder) return;

    const agora = Date.now();
    // Aumentamos um pouco o cooldown para 2 segundos para dar fôlego à IA
    if (agora - ultimoReconhecimento < 2000) return;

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

    // 2. Verificação de confiança (distância)
    if (menorDistancia < 0.6) {
        const letraDetectada = melhorLetra.toLowerCase();

        // 3. Se estivermos no modo pergunta e for uma opção válida (A, B, C ou D)
        if (modo === "pergunta" && ["a", "b", "c", "d"].includes(letraDetectada)) {
            
            // --- AQUI ESTÁ A MUDANÇA CRUCIAL ---
            // Travamos tudo ANTES de qualquer log ou comando
            podeResponder = false; 
            verificandoResposta = true; 
            ultimoReconhecimento = agora; // Atualiza o tempo do último sinal aceito

            console.log("🚀 Enviando resposta única para o servidor:", letraDetectada);
            status.innerText = "🖐️ Detectado: " + melhorLetra.toUpperCase() + " (Verificando...)";
            
            // Chama a função de enviar apenas UMA vez
            enviarResposta(letraDetectada);
        } 
        // Lógica para o modo alfabeto (se houver)
        else if (modo === "alfabeto") {
            ultimoReconhecimento = agora;
            status.innerText = "🖐️ Detectado: " + melhorLetra;
            // ... sua lógica de alfabeto aqui
        }
    }
}

// =====================
// MEDIAPIPE CONFIG
// =====================
const hands = new Hands({
    locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`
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
        for (const p of lm) vetor.push(p.x, p.y, p.z);
        reconhecerLetra(vetor);
    } else {
        status.innerText = "👐 Mão não detectada";
    }
});

// =====================
// WEB CAM CONTROL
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
        onFrame: async () => { await hands.send({image: video}); },
        width: 480, height: 360
    });
    await camera.start();
    
    if (modo === "pergunta") carregarPergunta();
});

// =====================
// COMUNICAÇÃO COM BACKEND
// =====================
async function carregarPergunta() {
    try {
        status.innerText = "⏳ Gerando pergunta com IA...";
        // Rota corrigida conforme o seu server.js
        const res = await fetch(`http://localhost:3000/gerar-pergunta?alunoId=${alunoId}`);
        const dados = await res.json();

        document.getElementById("pergunta").innerText = dados.pergunta;
        document.getElementById("a").innerText = "A) " + dados.a;
        document.getElementById("b").innerText = "B) " + dados.b;
        document.getElementById("c").innerText = "C) " + dados.c;
        document.getElementById("d").innerText = "D) " + dados.d;

        status.innerText = "🖐️ Faça o sinal da resposta!";
        status.style.color = "blue";
        podeResponder = true;
        verificandoResposta = false;
    } catch (err) {
        console.error("Erro ao carregar:", err);
        status.innerText = "❌ Erro ao conectar com servidor";
    }
}

async function enviarResposta(letra) {
    try {
        status.innerText = `⏳ Verificando letra ${letra.toUpperCase()}...`;
        
        const res = await fetch("http://localhost:3000/verificar", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({ alunoId: alunoId, resposta: letra })
        });

        const dados = await res.json();

        if (dados.resultado === "correto") {
            status.innerText = "✅ CORRETO! " + dados.mensagem;
            status.style.color = "green";
            pontuacaoPerguntas = dados.pontuacao;
            document.getElementById("pontuacaoPerguntas").innerText = pontuacaoPerguntas;
        } else {
            status.innerText = "❌ ERROU! " + dados.mensagem;
            status.style.color = "red";
        }

        // Espera 3 segundos e carrega a próxima
        setTimeout(carregarPergunta, 3000);
    } catch (err) {
        console.error("Erro ao verificar:", err);
        podeResponder = true;
        verificandoResposta = false;
    }
}