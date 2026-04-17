        // Validação de senha em tempo real
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const passwordError = document.getElementById('passwordError');
        const successMessage = document.getElementById('successMessage');
        const registerBtn = document.getElementById('registerBtn');
        const registerForm = document.getElementById('registerForm');

        function validatePassword() {
            const pass = password.value;
            const confirm = confirmPassword.value;
            
            if (confirm.length === 0) {
                passwordError.classList.remove('show');
                successMessage.classList.remove('show');
                registerBtn.disabled = false;
                return;
            }
            
            if (pass !== confirm) {
                passwordError.classList.add('show');
                successMessage.classList.remove('show');
                registerBtn.disabled = true;
            } else {
                passwordError.classList.remove('show');
                successMessage.classList.add('show');
                registerBtn.disabled = false;
            }
        }

        password.addEventListener('input', validatePassword);
        confirmPassword.addEventListener('input', validatePassword);

        // Submissão do formulário
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const pass = password.value;
            const confirm = confirmPassword.value;
            
            if (!email || !pass || !confirm) {
                alert('Por favor, preencha todos os campos!');
                return;
            }
            
            if (pass !== confirm) {
                alert('As senhas não coincidem!');
                return;
            }
            
            if (pass.length < 6) {
                alert('A senha deve ter pelo menos 6 caracteres!');
                return;
            }
            
            // Simulação de cadastro bem-sucedido
            alert('Cadastro realizado com sucesso!\nBem-vindo(a) ao HandCam!');
            
            // Aqui você pode adicionar a lógica para enviar os dados para o backend
            // window.location.href = 'dashboard.html';
        });
        
        // Validação de email simples
        const emailInput = document.getElementById('email');
        emailInput.addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (email && !emailRegex.test(email)) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '';
            }
        });
        
        emailInput.addEventListener('input', function() {
            this.style.borderColor = '';
        });