// =========================
// VLibras (seguro)
// =========================
document.addEventListener("DOMContentLoaded", function () {
    if (window.VLibras) {
        new window.VLibras.Widget('https://vlibras.gov.br/app');
    }
});


// =========================
// ANIMAÇÃO MÃO (SEGURA)
// =========================
document.addEventListener('DOMContentLoaded', function () {

    const hand = document.getElementById('dynamicHand');
    const container = document.getElementById('handContainer');
    const greetingBubble = document.getElementById('greetingBubble');
    const entrarBtn = document.getElementById('entrarBtn');
    const cadastrarBtn = document.getElementById('cadastrarBtn');

    if (!hand || !container || !greetingBubble) {
        return; // evita crash se não existir na página
    }

    let isWaving = false;
    let waveInterval;

    function waveHello() {
        if (isWaving) return;
        isWaving = true;

        greetingBubble.classList.add('show');

        setTimeout(() => {
            greetingBubble.classList.remove('show');
        }, 3000);

        let waveCount = 0;
        const maxWaves = 6;

        waveInterval = setInterval(() => {
            hand.style.transform =
                waveCount % 2 === 0
                    ? `rotate(15deg) scale(1.1)`
                    : `rotate(-15deg) scale(1.1)`;

            waveCount++;

            if (waveCount >= maxWaves) {
                clearInterval(waveInterval);
                hand.style.transform = `rotate(0deg) scale(1)`;
                isWaving = false;
            }
        }, 150);
    }

    // eventos da mão
    hand.addEventListener('click', waveHello);

    hand.addEventListener('mouseenter', function () {
        this.style.transform = 'rotate(5deg) scale(1.05)';
        greetingBubble.style.opacity = '0.5';
    });

    hand.addEventListener('mouseleave', function () {
        if (!isWaving) {
            this.style.transform = 'rotate(0deg) scale(1)';
        }
        greetingBubble.style.opacity = '0';
    });

    // botões (SÓ se existirem)
    if (entrarBtn) {
        entrarBtn.addEventListener('click', () => {
            window.location.href = "login.php";
        });
    }

    if (cadastrarBtn) {
        cadastrarBtn.addEventListener('click', () => {
            window.location.href = "cadastro.php";
        });
    }

});