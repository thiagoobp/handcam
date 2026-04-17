        document.addEventListener('DOMContentLoaded', function() {
            const termsIcon = document.getElementById('termsIcon');
            const container = document.getElementById('termsContainer');
            const greetingBubble = document.getElementById('greetingBubble');
            const concordoBtn = document.getElementById('concordoBtn');
            const voltarBtn = document.getElementById('voltarBtn');
            
            if (!termsIcon) return;
            
            let isAnimating = false;
            let pulseInterval;
            
            // Função para fazer o ícone pulsar
            function pulseIcon() {
                if (isAnimating) return;
                isAnimating = true;
                
                // Mostra o balão de saudação
                greetingBubble.classList.add('show');
                
                // Esconde o balão após 2 segundos
                setTimeout(() => {
                    greetingBubble.classList.remove('show');
                }, 3000);
                
                // Animação de pulsação
                let pulseCount = 0;
                const maxPulses = 6;
                
                pulseInterval = setInterval(() => {
                    if (pulseCount % 2 === 0) {
                        termsIcon.style.transform = `scale(1.2)`;
                        termsIcon.style.color = `#00d4ff`;
                    } else {
                        termsIcon.style.transform = `scale(1)`;
                        termsIcon.style.color = `rgba(255,255,255,0.3)`;
                    }
                    
                    pulseCount++;
                    
                    if (pulseCount >= maxPulses) {
                        clearInterval(pulseInterval);
                        termsIcon.style.transform = `scale(1)`;
                        isAnimating = false;
                    }
                }, 150);
                
                // Cria partículas comemorativas
                for (let i = 0; i < 20; i++) {
                    setTimeout(() => {
                        createParticle(termsIcon.offsetWidth / 2, termsIcon.offsetHeight / 2);
                    }, i * 50);
                }
            }
            
            // Função para criar partículas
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
                
                function animateParticle() {
                    opacity -= 0.02;
                    posY -= 3;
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
            
            // Evento de clique no ícone
            termsIcon.addEventListener('click', function(e) {
                pulseIcon();
            });
            
            // Evento de mouse enter no ícone
            termsIcon.addEventListener('mouseenter', function() {
                this.style.transition = 'transform 0.2s';
                this.style.transform = 'scale(1.05)';
                greetingBubble.style.opacity = '0.5';
            });
            
            termsIcon.addEventListener('mouseleave', function() {
                if (!isAnimating) {
                    this.style.transition = 'transform 0.3s';
                    this.style.transform = 'scale(1)';
                }
                greetingBubble.style.opacity = '0';
            });
            
            // Botão "Li e concordo" ativa a animação
            concordoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                pulseIcon();
                setTimeout(() => {
                    window.location.href = 'cadastro.php';
                }, 800);
            });
            
            // Botão voltar também ativa a animação
            voltarBtn.addEventListener('click', function(e) {
                e.preventDefault();
                pulseIcon();
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 500);
            });
            
            // Animação automática ao carregar
            setTimeout(() => {
                pulseIcon();
            }, 2000);
            
            // Efeito de pulsação sutil quando não está animando
            setInterval(() => {
                if (!isAnimating) {
                    termsIcon.style.transition = 'transform 0.5s';
                    termsIcon.style.transform = 'scale(1.02)';
                    setTimeout(() => {
                        termsIcon.style.transform = 'scale(1)';
                    }, 500);
                }
            }, 4000);
        });

const termsScroll = document.querySelector('.terms-scroll');
const concordoBtn = document.getElementById('concordoBtn');

concordoBtn.style.opacity = "0.5";
concordoBtn.style.pointerEvents = "none";

termsScroll.addEventListener('scroll', () => {
    if (termsScroll.scrollTop + termsScroll.clientHeight >= termsScroll.scrollHeight - 5) {
        concordoBtn.style.opacity = "1";
        concordoBtn.style.pointerEvents = "auto";
    }
});