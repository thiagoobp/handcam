    //Animação da mão dando "oi" 
        document.addEventListener('DOMContentLoaded', function() {
            const hand = document.getElementById('dynamicHand');
            const container = document.getElementById('handContainer');
            const greetingBubble = document.getElementById('greetingBubble');
            const entrarBtn = document.getElementById('entrarBtn');
            const cadastrarBtn = document.getElementById('cadastrarBtn');
            
            if (!hand) return;
            
            let isWaving = false;
            let waveInterval;
            
            // Função para fazer a mão dar "oi"
            function waveHello() {
                if (isWaving) return;
                isWaving = true;
                
                // Mostra o balão de saudação
                greetingBubble.classList.add('show');
                
                // Esconde o balão após 2 segundos
                setTimeout(() => {
                    greetingBubble.classList.remove('show');
                }, 3000);
                
                // Animação de aceno
                let waveCount = 0;
                const maxWaves = 6; // 4 acenos completos (para frente e para trás)
                
                waveInterval = setInterval(() => {
                    // Rotação para o aceno (5 graus para cada lado)
                    if (waveCount % 2 === 0) {
                        hand.style.transform = `rotate(15deg) scale(1.1)`;
                    } else {
                        hand.style.transform = `rotate(-15deg) scale(1.1)`;
                    }
                    
                    waveCount++;
                    
                    if (waveCount >= maxWaves) {
                        clearInterval(waveInterval);
                        // Volta ao normal
                        hand.style.transform = `rotate(0deg) scale(1)`;
                        isWaving = false;
                    }
                }, 150); // 150ms entre cada movimento
                
                // Cria partículas comemorativas
                for (let i = 0; i < 20; i++) {
                    setTimeout(() => {
                        createParticle(hand.offsetWidth / 2, hand.offsetHeight / 2);
                    }, i * 50);
                }
            }
            
            // Função para criar partículas
            function createParticle(x, y) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                particle.style.background = `hsl(${Math.random() * 60 + 200}, 70%, 50%)`; // tons de azul
                particle.style.width = Math.random() * 15 + 5 + 'px';
                particle.style.height = particle.style.width;
                container.appendChild(particle);
                
                let opacity = 1;
                let posY = 0;
                let posX = (Math.random() - 0.5) * 150;
                let rotation = 0;
                
                function animateParticle() {
                    opacity -= 0.02;
                    posY -= 3; // sobe
                    rotation += 10;
                    
                    if (opacity <= 0) {
                        particle.remove();
                        return;
                    }
                    
                    particle.style.transform = `translate(${posX}px, ${posY}px) rotate(${rotation}deg)`;
                    particle.style.opacity = opacity;
                    
                    requestAnimationFrame(animateParticle);
                }
                
                requestAnimationFrame(animateParticle);
            }
            
            // Evento de clique na mão
            hand.addEventListener('click', function(e) {
                waveHello();
            });
            
            // Evento de mouse enter na mão
            hand.addEventListener('mouseenter', function() {
                // Pequena prévia do aceno
                this.style.transition = 'transform 0.2s';
                this.style.transform = 'rotate(5deg) scale(1.05)';
                
                // Pequena prévia do balão
                greetingBubble.style.opacity = '0.5';
            });
            
            hand.addEventListener('mouseleave', function() {
                if (!isWaving) {
                    this.style.transition = 'transform 0.3s';
                    this.style.transform = 'rotate(0deg) scale(1)';
                }
                greetingBubble.style.opacity = '0';
            });
            
            // Botões também ativam o aceno
            entrarBtn.addEventListener('mouseenter', function() {
                if (!isWaving) {
                    hand.style.transition = 'transform 0.2s';
                    hand.style.transform = 'rotate(5deg) scale(1.05)';
                }
            });
            
            entrarBtn.addEventListener('mouseleave', function() {
                if (!isWaving) {
                    hand.style.transition = 'transform 0.3s';
                    hand.style.transform = 'rotate(0deg) scale(1)';
                }
            });
            
            entrarBtn.addEventListener('click', function() {
                waveHello();
            });
            
            cadastrarBtn.addEventListener('mouseenter', function() {
                if (!isWaving) {
                    hand.style.transition = 'transform 0.2s';
                    hand.style.transform = 'rotate(-5deg) scale(1.05)';
                }
            });
            
            cadastrarBtn.addEventListener('mouseleave', function() {
                if (!isWaving) {
                    hand.style.transition = 'transform 0.3s';
                    hand.style.transform = 'rotate(0deg) scale(1)';
                }
            });
            
            cadastrarBtn.addEventListener('click', function() {
                waveHello();
            });
            
            // Aceno automático após 2 segundos (saudação inicial)
            setTimeout(() => {
                waveHello();
            }, 2000);
            
            // Efeito de pulsação sutil quando não está acenando
            setInterval(() => {
                if (!isWaving) {
                    hand.style.transition = 'transform 0.5s';
                    hand.style.transform = 'scale(1.02)';
                    setTimeout(() => {
                        hand.style.transform = 'scale(1)';
                    }, 500);
                }
            }, 4000);
        });

        //Rotas Botões
document.getElementById("alfabetoBtn").onclick = () => {
  localStorage.setItem("modo", 1);
  window.location.href = "escolhaNivel.php?modo=1";
};

document.getElementById("numerosBtn").onclick = () => {
  localStorage.setItem("modo", 2);
  window.location.href = "escolhaNivel.php?modo=2";
};

document.getElementById("perguntaBtn").onclick = () => {
  localStorage.setItem("modo", 3);
  window.location.href = "perguntas.php?modo=3";
};

document.getElementById("palavrasBtn").onclick = () => {
  localStorage.setItem("modo", 4);
  window.location.href = "palavras.php?modo=4";
};
