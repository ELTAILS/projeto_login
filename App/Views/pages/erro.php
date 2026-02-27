<div class="container error-container">
    <div class="error-content">
        <div class="error-icon">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <h1 class="error-title">Oops! Algo deu errado</h1>
        <p class="error-description">Desculpe, ocorreu um erro ao processar sua solicitação. Por favor, tente novamente mais tarde.</p>
        
        <div class="alert alert-danger alert-custom" role="alert">
            <i class="fas fa-times-circle me-2"></i>
            <strong>Erro detectado!</strong> Se o problema persistir, Pare de mexer na <strong>URL</strong> 😊
        </div>

        <div class="error-actions">
            <a href="login" class="btn btn-primary btn-lg btn-action">
                <i class="fas fa-sign-in-alt me-2"></i>Ir para Login
            </a>
            <a href="<?= BASE_URL ?>" class="btn btn-success btn-lg btn-action">
                <i class="fas fa-user-plus me-2"></i>Criar Conta
            </a>
        </div>
    </div>
</div>