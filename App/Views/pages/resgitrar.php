<!-- Caixa de Aviso -->
<div class="container mt-4">
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Aviso:</strong> Não coloque informações reais neste site. Este é um site de demonstração de login. Todas as informações fornecidas são apenas para fins educacionais.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>

<div class="auth-container">
    <div class="auth-wrapper">
        <!-- Ícone do Usuário -->
        <div class="auth-icon">
            <i class="fas fa-user-plus"></i>
        </div>

        <!-- Título -->
        <h1 class="auth-title">Criar Conta</h1>

        <!-- Formulário de Registro -->
        <form class="auth-form" id="registerForm">
            <!-- Campo Nome -->
            <!-- id: nomeRegistro - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input 
                        type="text" 
                        id="nomeRegistro" 
                        class="auth-input" 
                        placeholder="Nome Completo"
                        required
                    >
                </div>
            </div>

            <!-- Campo Email -->
            <!-- id: emailRegistro - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        type="email" 
                        id="emailRegistro" 
                        class="auth-input" 
                        placeholder="Email"
                        required
                    >
                </div>
            </div>

            <!-- Campo Senha -->
            <!-- id: senhaRegistro - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        id="senhaRegistro" 
                        class="auth-input" 
                        placeholder="Senha"
                        required
                    >
                </div>
            </div>

            <!-- Campo Confirmar Senha -->
            <!-- id: confirmarSenha - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        id="confirmarSenha" 
                        class="auth-input" 
                        placeholder="Confirmar Senha"
                        required
                    >
                </div>
            </div>

            <!-- Termos de Uso -->
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" class="checkbox-input" name="termos" required>
                    <span>Concordo com os <a href="#" class="auth-link">Termos de Uso</a></span>
                </label>
            </div>

            <!-- Botão Registrar -->
            <button type="submit" class="auth-button">CRIAR CONTA</button>
        </form>

        <!-- Links de Ação -->
        <div class="auth-footer">
            <p>
                <a href="home" class="auth-link">Continuar como Convidado</a>
                <br><br>
                Já tem uma conta? <a href="login" class="auth-link">Faça login</a>
            </p>
        </div>
    </div>
</div>