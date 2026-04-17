    new window.VLibras.Widget('https://vlibras.gov.br/app');

    function enviarTexto() {
      const input = document.getElementById("inputTexto");
      const texto = input.value.trim();
      if (!texto) {
        return;
      }

      // Adiciona à lista visível
      const lista = document.getElementById("lista-palavras");
      const novoItem = document.createElement("div");
      novoItem.textContent = texto;
      lista.appendChild(novoItem);

      // Atualiza o elemento invisível para VLibras
      const display = document.getElementById("texto-para-traduzir");
      display.textContent = texto;

      // Foco e seleção para VLibras ler
      display.focus();
      if (window.getSelection) {
        const selection = window.getSelection();
        const range = document.createRange();
        range.selectNodeContents(display);
        selection.removeAllRanges();
        selection.addRange(range);
      }

      // Limpa e foca novamente no input
      input.value = "";
      input.focus();

      // Scroll automático para último item
      lista.scrollTop = lista.scrollHeight;
    }

    // Evento de teclado: Enter envia a palavra
    const inputField = document.getElementById("inputTexto");
    inputField.addEventListener("keydown", function(event) {
      if (event.key === "Enter") {
        event.preventDefault(); // previne envio de formulário
        enviarTexto();
      }
    });
  
