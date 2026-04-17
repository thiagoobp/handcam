let pontos = 0;

// =====================
// INICIALIZAÇÃO
// =====================
document.addEventListener("DOMContentLoaded", () => {

  // =====================
  // ELEMENTOS DA MÃO
  // =====================
  const hand = document.getElementById('dynamicHand');
  const container = document.getElementById('handContainer');
  const greetingBubble = document.getElementById('greetingBubble');

  const alfabetoBtn = document.getElementById("alfabetoBtn");
  const numerosBtn = document.getElementById("numerosBtn");
  const perguntaBtn = document.getElementById("perguntaBtn");
  const palavrasBtn = document.getElementById("palavrasBnt");

  if (!hand) return;

  let isWaving = false;
  let waveInterval;

  // =====================
  // ANIMAÇÃO DA MÃO
  // =====================
  function waveHello() {
    if (isWaving) return;
    isWaving = true;

    if (greetingBubble) {
      greetingBubble.classList.add('show');

      setTimeout(() => {
        greetingBubble.classList.remove('show');
      }, 3000);
    }

    let waveCount = 0;
    const maxWaves = 6;

    waveInterval = setInterval(() => {
      if (waveCount % 2 === 0) {
        hand.style.transform = `rotate(15deg) scale(1.1)`;
      } else {
        hand.style.transform = `rotate(-15deg) scale(1.1)`;
      }

      waveCount++;

      if (waveCount >= maxWaves) {
        clearInterval(waveInterval);
        hand.style.transform = `rotate(0deg) scale(1)`;
        isWaving = false;
      }
    }, 150);
  }

  function createParticle(x, y) {
    const particle = document.createElement('div');
    particle.className = 'particle';
    particle.style.left = x + 'px';
    particle.style.top = y + 'px';
    particle.style.background = `hsl(${Math.random() * 60 + 200}, 70%, 50%)`;
    particle.style.width = Math.random() * 15 + 5 + 'px';
    particle.style.height = particle.style.width;

    container.appendChild(particle);

    let opacity = 1;
    let posY = 0;
    let posX = (Math.random() - 0.5) * 150;
    let rotation = 0;

    function animate() {
      opacity -= 0.02;
      posY -= 3;
      rotation += 10;

      if (opacity <= 0) {
        particle.remove();
        return;
      }

      particle.style.transform = `translate(${posX}px, ${posY}px) rotate(${rotation}deg)`;
      particle.style.opacity = opacity;

      requestAnimationFrame(animate);
    }

    requestAnimationFrame(animate);
  }

  // =====================
  // EVENTOS DA MÃO
  // =====================
  hand.addEventListener('click', waveHello);

  hand.addEventListener('mouseenter', function () {
    this.style.transform = 'rotate(5deg) scale(1.05)';
    if (greetingBubble) greetingBubble.style.opacity = '0.5';
  });

  hand.addEventListener('mouseleave', function () {
    if (!isWaving) this.style.transform = 'rotate(0deg) scale(1)';
    if (greetingBubble) greetingBubble.style.opacity = '0';
  });

  // =====================
  // BOTÕES PRINCIPAIS (MODO)
  // =====================
  if (alfabetoBtn) {
    alfabetoBtn.onclick = () => {
      localStorage.setItem("modoAtual", "alfabeto");
      window.location.href = "escolhaNivel.php?modo=alfabeto";
    };
  }

  if (numerosBtn) {
    numerosBtn.onclick = () => {
      localStorage.setItem("modoAtual", "numero");
      window.location.href = "escolhaNivel.php?modo=numero";
    };
  }

  if (perguntaBtn) {
    perguntaBtn.onclick = () => {
      window.location.href = "perguntas.php";
    };
  }

  if (palavrasBtn) {
    palavrasBtn.onclick = () => {
      window.location.href = "palavras.php";
    };
  }

  // =====================
  // ACENO AUTOMÁTICO
  // =====================
  setTimeout(() => {
    waveHello();
  }, 2000);

  setInterval(() => {
    if (!isWaving && hand) {
      hand.style.transform = 'scale(1.02)';
      setTimeout(() => {
        hand.style.transform = 'scale(1)';
      }, 500);
    }
  }, 4000);

});

// =====================
// SALVAR PONTOS (USO GLOBAL)
// =====================
async function salvarPontos(pontosGanhos) {
  try {
    const res = await fetch("salvarPontos.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        pontos: pontosGanhos,
        modo: localStorage.getItem("modoAtual") || "alfabeto",
        dificuldade: localStorage.getItem("nivelAtual") || "facil"
      })
    });

    const data = await res.text();
    console.log("Resposta PHP:", data);

  } catch (err) {
    console.error("Erro salvar pontos:", err);
  }
}