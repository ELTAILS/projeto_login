<div class="auth-container">
    <div class="auth-wrapper">
        <!-- Ícone do Usuário -->
        <div class="auth-icon">
            <i class="fas fa-user"></i>
        </div>

        <!-- Título -->
        <h1 class="auth-title">Acesso de Usuário</h1>

        <!-- Formulário de Login -->
        <form class="auth-form" id="loginForm">
            <!-- Campo Email -->
            <!-- id: emailLogin - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        type="email" 
                        id="emailLogin" 
                        class="auth-input" 
                        placeholder="Email ou Usuário"
                        required
                    >
                </div>
            </div>

            <!-- Campo Senha -->
            <!-- id: senhaLogin - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        id="senhaLogin" 
                        class="auth-input" 
                        placeholder="Senha"
                        required
                    >
                </div>
            </div>

            <!-- Lembrar e Recuperar Senha -->
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" class="checkbox-input" name="lembrar">
                    <span>Lembrar-me</span>
                </label>
                <a href="esqueceuSenha" class="forgot-password">Esqueceu a Senha?</a>
            </div>

            <!-- Botão Login -->
            <button type="submit" class="auth-button">ENTRAR</button>
        </form>

        <!-- Link de Registro -->
        <div class="auth-footer">
            <p>Não tem uma conta? <a href="<?= BASE_URL ?>" class="auth-link">Registre-se aqui</a></p>
        </div>
    </div>
</div>

<script src="assets/js/enviarLogin.js"></script>