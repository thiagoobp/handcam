const express = require("express");
const cors = require("cors");
const path = require("path");

// Inteligência artificial com Groq
require("dotenv").config();

const app = express();

// Servir arquivos estáticos da pasta Handcam
app.use(express.static(path.join(__dirname, "../Handcam")));
app.use(cors());
app.use(express.json());

//Temas da ia

const temasLibras = [
  "Saudações e Apresentação",
  "Família e Parentesco",
  "Verbos de Movimento",
  "Expressões Faciais Gramaticais",
  "Configuração de Mão e Pontos de Articulação",
  "Calendário, Dias da Semana e Meses",
  "Cores e Adjetivos",
  "Contexto Escolar e Profissional",
  "História da Educação de Surdos",
  "Classificadores (CL)"
];

// Armazenamento das sessões dos alunos
const sessoesAlunos = new Map();

// Perguntas de fallback caso a IA falhe
function gerarPerguntaFallback(nivel) {
  const perguntasBase = {
    iniciante: [
      {
        pergunta: "Qual é o sinal para 'OLÁ' em Libras?",
        a: "Mão aberta balançando de um lado para outro",
        b: "Mão fechada com polegar para cima",
        c: "Mão em formato de 'C' perto da boca",
        d: "Mão espalmada para frente",
        correta: "a"
      },
      {
        pergunta: "O que significa a expressão facial na Libras?",
        a: "É opcional e só mostra emoção",
        b: "Faz parte da gramática e pode mudar o significado",
        c: "Só serve para perguntas",
        d: "Não tem importância na comunicação",
        correta: "b"
      },
      {
        pergunta: "Como se sinaliza 'OBRIGADO' em Libras?",
        a: "Mão aberta no peito fazendo movimento para frente",
        b: "Polegar e mindinho estendidos perto da boca",
        c: "Mão fechada balançando",
        d: "Apontar para a pessoa",
        correta: "a"
      }
    ],
    intermediario: [
      {
        pergunta: "Qual a diferença entre os sinais de 'APRENDER' e 'ENSINAR'?",
        a: "A direção do movimento",
        b: "O número de mãos usadas",
        c: "A expressão facial",
        d: "Não há diferença",
        correta: "a"
      },
      {
        pergunta: "Em Libras, como se sinaliza 'PALAVRA'?",
        a: "Dedo indicador desenhando um círculo na palma",
        b: "Mãos batendo uma na outra",
        c: "Dedos estalando",
        d: "Mão aberta na frente da boca",
        correta: "a"
      }
    ],
    avancado: [
      {
        pergunta: "O que são os 'classificadores' na Libras?",
        a: "Sinais que classificam objetos por tamanho e forma",
        b: "Notas escolares em Libras",
        c: "Tipos de expressões faciais",
        d: "Categorias gramaticais",
        correta: "a"
      },
      {
        pergunta: "Como se sinaliza 'PROIBIDO' em Libras?",
        a: "Mãos em X na frente do corpo com expressão facial séria",
        b: "Dedo indicador balançando",
        c: "Mão aberta empurrando",
        d: "Polegar para baixo",
        correta: "a"
      }
    ]
  };

  const perguntasNivel = perguntasBase[nivel] || perguntasBase.iniciante;
  return perguntasNivel[Math.floor(Math.random() * perguntasNivel.length)];
}

// Função para gerar pergunta personalizada com Groq
async function gerarPerguntaPersonalizada(nivel, historico) {
  try {
    console.log(`🤖 Gerando pergunta nível ${nivel} com Groq...`);

    const temaSorteado = temasLibras[Math.floor(Math.random() * temasLibras.length)];

    const response = await fetch("https://api.groq.com/openai/v1/chat/completions", {
      method: "POST",
      headers: {
        "Authorization": `Bearer ${process.env.GROQ_API_KEY}`,
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        model: "llama-3.1-8b-instant",
        messages: [
          {
            role: "system",
            content: `Você é um professor de Libras criativo e dinâmico. 
        Sua limitação técnica é que o aluno só sinaliza letras de 'A' até 'Y'.
        
        REGRAS DE OURO PARA EVITAR REPETIÇÃO:
        1. Gere perguntas sobre o tema específico: ${temaSorteado}.
        2. Alterne entre perguntar o significado de um sinal, a regra gramatical ou o parâmetro do sinal.
        3. Escolha 4 letras ÚNICAS e ALEATÓRIAS entre 'A' e 'Y' para as chaves do objeto "opcoes".
        4. O campo "correta" deve ser a letra da alternativa certa.`
          },
          {
            role: "user",
            content: `Gere uma pergunta de nível ${nivel}. 
        Histórico recente (NÃO REPITA ESTAS): ${historico}.
        
        Retorne APENAS o JSON neste formato:
        {
          "pergunta": "Texto da pergunta inédita?",
          "opcoes": { "letra1": "desc", "letra2": "desc", "letra3": "desc", "letra4": "desc" },
          "correta": "letra1",
          "tema": "${temaSorteado}"
        }`
          }
        ],
        temperature: 1.0,        // Aumentado para 1.0 para máxima criatividade
        presence_penalty: 0.8,   // Penaliza a IA se ela tentar repetir temas ou palavras
        frequency_penalty: 0.5,  // Evita que a IA use termos muito comuns repetidamente
        response_format: { type: "json_object" }
      })
    });
    if (!response.ok) {
      const errorData = await response.json();
      console.error("❌ Erro detalhado da Groq:", errorData);
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const result = await response.json();
    const texto = result.choices[0]?.message?.content || "";

    const pergunta = JSON.parse(texto.trim());

    if (!pergunta.pergunta || !pergunta.correta) {
      throw new Error("JSON incompleto");
    }

    console.log("✅ Pergunta gerada com sucesso!");
    return pergunta;

  } catch (error) {
    console.error("❌ Falha na IA, usando fallback:", error.message);
    return gerarPerguntaFallback(nivel);
  }
}

// Rota para iniciar sessão do aluno
// Rota para iniciar/resetar sessão do aluno
app.post("/iniciar-sessao", (req, res) => {
  const { alunoId, nivel = "iniciante" } = req.body;

  if (!alunoId) {
    return res.status(400).json({ erro: "alunoId é obrigatório" });
  }

  // ZERA TUDO: Criamos um novo objeto de sessão do zero para este ID
  const novaSessao = {
    nivel: nivel,
    historico: [],
    acertos: 0,
    erros: 0,
    pontuacao: 0,       // Pontos zerados aqui
    ultimaPergunta: null,
    dataInicio: new Date()
  };

  sessoesAlunos.set(alunoId, novaSessao);

  console.log(`♻️ Sessão REINICIADA (Pontos Zerados) para ${alunoId} - Nível: ${nivel}`);

  res.json({
    mensagem: "Sessão zerada e iniciada com sucesso",
    alunoId,
    nivel,
    pontuacao: 0
  });
});

// Rota para gerar nova pergunta
app.get("/gerar-pergunta", async (req, res) => {
  try {
    const { alunoId } = req.query;

    if (!alunoId) {
      return res.status(400).json({ erro: "alunoId é obrigatório" });
    }

    if (!sessoesAlunos.has(alunoId)) {
      sessoesAlunos.set(alunoId, {
        nivel: "iniciante",
        historico: [],
        acertos: 0,
        erros: 0,
        pontuacao: 0
      });
    }

    const sessao = sessoesAlunos.get(alunoId);

    // Verifica se já existe uma pergunta atual (quando o usuário errou)
    if (sessao.ultimaPergunta) {
      console.log(`📝 Reutilizando pergunta existente para ${alunoId}`);
      const { correta, ...perguntaParaCliente } = sessao.ultimaPergunta;
      return res.json(perguntaParaCliente);
    }

    // Só gera nova pergunta se não existir uma atual (ou seja, quando acertou a anterior)
    const pergunta = await gerarPerguntaPersonalizada(
      sessao.nivel,
      JSON.stringify(sessao.historico.slice(-3))
    );

    sessao.ultimaPergunta = pergunta;
    sessoesAlunos.set(alunoId, sessao);

    console.log(`📝 Nova pergunta gerada para ${alunoId}:`, pergunta.pergunta);

    const { correta, ...perguntaParaCliente } = pergunta;
    res.json(perguntaParaCliente);

  } catch (error) {
    console.error("❌ Erro ao gerar pergunta:", error);
    res.status(500).json({ erro: "Erro ao gerar pergunta" });
  }
});

// Rota para verificar resposta - MODIFICADA
app.post("/verificar", (req, res) => {
  const { alunoId, resposta } = req.body;

  if (!alunoId || !resposta) {
    return res.status(400).json({ erro: "alunoId e resposta são obrigatórios" });
  }

  const sessao = sessoesAlunos.get(alunoId);
  if (!sessao || !sessao.ultimaPergunta) {
    return res.status(400).json({
      erro: "Sessão inválida. Clique em 'Nova Pergunta' primeiro."
    });
  }

  const pergunta = sessao.ultimaPergunta;
  const correto = (resposta.toLowerCase() === pergunta.correta.toLowerCase());

  // Atualizar histórico
  sessao.historico.push({
    pergunta: pergunta.pergunta,
    respostaUsuario: resposta,
    respostaCorreta: pergunta.correta,
    correto,
    data: new Date()
  });

  if (correto) {
    sessao.acertos++;
    sessao.pontuacao += 10;

    // Ajustar nível baseado no desempenho
    if (sessao.acertos >= 5 && sessao.nivel === "iniciante") {
      sessao.nivel = "intermediario";
      console.log(`📈 ${alunoId} avançou para nível intermediário!`);
    } else if (sessao.acertos >= 10 && sessao.nivel === "intermediario") {
      sessao.nivel = "avancado";
      console.log(`📈 ${alunoId} avançou para nível avançado!`);
    }

    // Quando acerta, remove a pergunta atual para forçar nova pergunta
    sessao.ultimaPergunta = null;

    console.log(`✅ ${alunoId} acertou! Pontuação: ${sessao.pontuacao}`);

  } else {
    sessao.erros++;
    sessao.pontuacao = Math.max(0, sessao.pontuacao - 5);

    // Se errar muito, volta um nível
    if (sessao.erros >= 3 && sessao.nivel === "avancado") {
      sessao.nivel = "intermediario";
      console.log(`📉 ${alunoId} voltou para nível intermediário`);
    } else if (sessao.erros >= 5 && sessao.nivel === "intermediario") {
      sessao.nivel = "iniciante";
      console.log(`📉 ${alunoId} voltou para nível iniciante`);
    }

    // Quando erra, MANTÉM a pergunta atual
    console.log(`🔄 ${alunoId} errou, mantendo a mesma pergunta`);
  }

  sessoesAlunos.set(alunoId, sessao);

  res.json({
    resultado: correto ? "correto" : "errado",
    mensagem: correto ? "🎉 Parabéns! Resposta correta!" : "😢 Resposta incorreta. Tente novamente!",
    pontuacao: sessao.pontuacao,
    acertos: sessao.acertos,
    erros: sessao.erros,
    nivel: sessao.nivel,
    manterPergunta: !correto, // Se errou, mantém a pergunta
    carregarNovaPergunta: correto // Se acertou, vai carregar nova pergunta
  });
});

// Rota para obter estatísticas
app.get("/estatisticas/:alunoId", (req, res) => {
  const { alunoId } = req.params;
  const sessao = sessoesAlunos.get(alunoId);

  if (!sessao) {
    return res.status(404).json({ erro: "Aluno não encontrado" });
  }

  res.json({
    alunoId,
    nivel: sessao.nivel,
    acertos: sessao.acertos,
    erros: sessao.erros,
    pontuacao: sessao.pontuacao,
    totalPerguntas: sessao.historico.length,
    aproveitamento: sessao.historico.length > 0
      ? Math.round((sessao.acertos / sessao.historico.length) * 100)
      : 0
  });
});

// Rota de teste
app.get("/", (req, res) => {
  res.sendFile(path.join(__dirname, "../Handcam/perguntas.html"));
});

app.listen(3000, () => {
  console.log("\n🚀 Servidor rodando em http://localhost:3000");
  console.log("📁 Servindo arquivos de:", path.join(__dirname, "../Handcam"));
  console.log("🤖 Groq configurado com sucesso!");
  console.log("📝 Usando modelo: llama-3.1-8b-instant");
  console.log("⏱️  Tempo entre perguntas: 5 segundos (gerenciado pelo frontend)\n");
});