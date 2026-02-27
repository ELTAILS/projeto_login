<div class="auth-container">
    <div class="auth-wrapper">
        <!-- Ícone de Chave -->
        <div class="auth-icon">
            <i class="fas fa-key"></i>
        </div>

        <!-- Título -->
        <h1 class="auth-title">Recuperar Senha</h1>

        <!-- Descrição -->
        <p class="recovery-description">
            Digite o email associado à sua conta e seguiremos com a recuperação de senha.
        </p>

        <!-- Alerta Informativo -->
        <div class="alert alert-info alert-recovery" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Aviso:</strong> Em um aplicativo real, um link de recuperação seria enviado para seu email. Como este é um site educativo, você será redirecionado diretamente para definir uma nova senha.
        </div>

        <!-- Formulário de Recuperação -->
        <form class="auth-form" id="recoveryForm">
            <!-- Campo Email -->
            <!-- id: emailRecuperacao - para consumir API JS de validação e envio -->
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        type="email" 
                        id="emailRecuperacao" 
                        class="auth-input" 
                        placeholder="Digite seu email"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        id="novaSenha" 
                        class="auth-input" 
                        placeholder="Digite sua nova Senha"
                        required
                    >
                </div>
            </div>

            <!-- Botão Recuperar -->
            <button type="submit" class="auth-button">RECUPERAR SENHA</button>
        </form>

        <!-- Links de Ação -->
        <div class="auth-footer">
            <p>
                <a href="login" class="auth-link">Voltar para Login</a> | 
                <a href="<?= BASE_URL ?>" class="auth-link">Criar Nova Conta</a>
            </p>
        </div>
    </div>
</div>

<script src="assets/js/alterarSenha.js"></script>