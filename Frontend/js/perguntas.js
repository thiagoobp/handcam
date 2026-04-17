// =====================
// ELEMENTOS
// =====================
const video = document.getElementById("webcam");
const canvas = document.getElementById("output_canvas");
const ctx = canvas.getContext("2d");
const status = document.getElementById("recognizedGesture");

let pontuacaoPerguntas = 0;
const alunoId = "thiago_teste"; // ID do aluno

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
        const res = await fetch("data/letras.json");
        biblioteca = await res.json();
        console.log("✓ Biblioteca carregada:", biblioteca.length);
    } catch (e) {
        console.error("❌ Erro ao carregar biblioteca:", e);
    }
}

// =====================
// FUNÇÕES DE RECONHECIMENTO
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
    const escala = Math.sqrt(dx * dx + dy * dy + dz * dz) || 1;
    for (let i = 0; i < landmarks.length; i += 3) {
        lm.push((landmarks[i] - x0) / escala);
        lm.push((landmarks[i + 1] - y0) / escala);
        lm.push((landmarks[i + 2] - z0) / escala);
    }
    return lm;
}

// =====================
// RECONHECER SINAL
// =====================
function reconhecerLetra(landmarks) {
    if (verificandoResposta || !podeResponder) return;

    const agora = Date.now();
    // Aumentamos um pouco o intervalo para evitar capturas duplas acidentais
    if (agora - ultimoReconhecimento < 2000) return;

    const lmNormalizado = normalizar(landmarks);
    let melhorLetra = null;
    let menorDistancia = Infinity;

    // Busca na biblioteca o sinal mais próximo
    for (const amostra of biblioteca) {
        const amostraNormalizada = normalizar(amostra.landmarks);
        const d = distancia(lmNormalizado, amostraNormalizada);
        if (d < menorDistancia) {
            menorDistancia = d;
            melhorLetra = amostra.label;
        }
    }

    // Se a confiança for boa (distância menor que 0.6)
    if (menorDistancia < 0.6) {
        const letraDetectada = melhorLetra.toLowerCase();

        // --- MUDANÇA AQUI: Verificação Dinâmica ---
        // Pegamos todas as letras que estão atualmente nos botões de resposta
        const botoes = ["a", "b", "c", "d"];
        const letrasAtivasNaTela = botoes.map(id => {
            const el = document.getElementById(id);
            return el ? el.getAttribute("data-letra") : null;
        });

        // Só enviamos a resposta se a letra que a mão fez for uma das opções da pergunta
        if (letrasAtivasNaTela.includes(letraDetectada)) {
            podeResponder = false;
            verificandoResposta = true;
            ultimoReconhecimento = agora;

            console.log("🚀 Sinal detectado e válido para a pergunta:", letraDetectada);
            status.innerText = "🖐️ Detectado: " + letraDetectada.toUpperCase() + " (Verificando...)";
            status.style.color = "orange";

            // Chama a função que envia para o seu servidor Groq
            enviarResposta(letraDetectada);
        } else {
            // Caso a mão faça uma letra que não está nas opções (ex: fez 'Z' mas as opções são A, B, G, L)
            status.innerText = "Sinal " + letraDetectada.toUpperCase() + " não está nas opções.";
            status.style.color = "gray";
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
        onFrame: async () => { await hands.send({ image: video }); },
        width: 480, height: 360
    });
    await camera.start();

    carregarPergunta();
});

// =====================
// BACKEND
// =====================
async function carregarPergunta() {
    try {
        // 1. Bloqueia reconhecimento para evitar respostas acidentais durante a carga
        podeResponder = false;
        verificandoResposta = true;

        status.innerText = "⏳ Gerando pergunta com IA (A-Y)...";
        status.style.color = "orange";

        document.getElementById("pergunta").innerText = "Sorteando novo tema...";
        document.getElementById("a").innerText = "";
        document.getElementById("b").innerText = "";
        document.getElementById("c").innerText = "";
        document.getElementById("d").innerText = "";
        // ... restando do fetch

        // Chamada ao backend
        const res = await fetch(`http://localhost:3000/gerar-pergunta?alunoId=${alunoId}`);
        const dados = await res.json();

        if (dados.erro) {
            status.innerText = "❌ Erro: " + dados.erro;
            return;
        }

        // 2. Preenche o texto da pergunta
        document.getElementById("pergunta").innerText = dados.pergunta;

        // 3. Mapeia as opções dinâmicas da IA para os seus botões
        const letrasSorteadas = Object.keys(dados.opcoes); // Ex: ["G", "L", "A", "P"]

        // Usando os IDs exatos dos seus botões HTML
        const idsInterface = ["a", "b", "c", "d"];

        idsInterface.forEach((id, index) => {
            const elemento = document.getElementById(id);
            if (elemento && letrasSorteadas[index]) {
                const letraLibras = letrasSorteadas[index].toUpperCase();
                const descricao = dados.opcoes[letrasSorteadas[index]];

                // Define o texto que aparece no botão: "G) O que é Libras?"
                elemento.innerText = `${letraLibras}) ${descricao}`;

                // Define o atributo data-letra para que a lógica de verificação saiba
                // qual letra este botão representa no momento (fundamental para o reconhecimento)
                elemento.setAttribute("data-letra", letraLibras.toLowerCase());

                // Limpa estilos de acerto/erro anteriores se houver
                elemento.style.backgroundColor = "";
            }
        });

        status.innerText = "🖐️ Faça o sinal de uma das letras acima!";
        status.style.color = "blue";

        // 4. Delay de segurança de 1.5s antes de liberar a câmera
        // Isso impede que a mão levantada da pergunta anterior cause um "auto-click"
        setTimeout(() => {
            podeResponder = true;
            verificandoResposta = false;
            console.log("✅ Sistema pronto para nova resposta.");
        }, 1500);

    } catch (err) {
        console.error("Erro ao carregar pergunta:", err);
        status.innerText = "❌ Erro ao conectar com servidor";
        // Tenta recuperar em 5 segundos
        setTimeout(carregarPergunta, 5000);
    }
}

async function enviarResposta(letra) {
    try {
        status.innerText = `⏳ Verificando letra ${letra.toUpperCase()}...`;

        const res = await fetch("http://localhost:3000/verificar", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ alunoId: alunoId, resposta: letra })
        });
        const dados = await res.json();

        if (dados.resultado === "correto") {
            status.innerText = "✅ CORRETO! Gerando próxima...";
            status.style.color = "green";
        } else {
            status.innerText = "❌ ERROU! Tente o mesmo sinal novamente...";
            status.style.color = "red";
        }

        // Atualiza a pontuação na tela
        if (dados.pontuacao !== undefined) {
            document.getElementById("pontuacaoPerguntas").innerText = dados.pontuacao;
        }

        // ESPERA 3 segundos para o aluno ver o resultado e recarrega
        setTimeout(() => {
            carregarPergunta();
        }, 3000);

    } catch (err) {
        console.error("Erro ao enviar resposta:", err);
        status.innerText = "❌ Erro na verificação";
        // Destrava o reconhecimento em caso de erro de rede
        podeResponder = true;
        verificandoResposta = false;
    }
}