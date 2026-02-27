<?php
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $isGuest = empty($_SESSION['usuario_id']);
    $displayName = $isGuest ? 'Convidado' : ($_SESSION['usuario_nome'] ?? '');
    $displayEmail = $isGuest ? 'Não registrado' : ($_SESSION['usuario_email'] ?? '');
    $displayPassword = $isGuest ? 'Não disponível' : '●●●●●●●●';
?>

<div class="container home-container">
    <div class="home-content">
        <!-- Seção de Informações do Usuário -->
        <div class="user-info-section">
            <div class="user-header">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2 class="user-welcome">Bem-vindo(a)</h2>
            </div>

            <div class="user-details">
                <div class="detail-item">
                    <label class="detail-label">Nome:</label>
                    <p class="detail-value" id="userNameDisplay"><?= htmlspecialchars($displayName) ?></p>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Email:</label>
                    <p class="detail-value" id="userEmailDisplay"><?= htmlspecialchars($displayEmail) ?></p>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Senha:</label>
                    <p class="detail-value" id="userPasswordDisplay"><?= htmlspecialchars($displayPassword) ?></p>
                </div>

                <button class="home-button logout-button" onclick="window.location.href='deslogarUsuario'">
                    <i class="fas fa-sign-out-alt me-2"></i>Deslogar
                </button>
            </div>
        </div>

        <!-- Seção de Atualizar Informações -->
        <div class="update-form-section">
            <h3 class="form-title">Atualizar Informações</h3>
            <?php if(!$isGuest): ?>
            <form class="update-form" id="updateForm">
                <!-- Campo Nome -->
                <!-- id: nomeHome - para consumir API JS de validação e envio -->
                <div class="form-group-home">
                    <label for="nomeHome" class="form-label-home">Novo Nome</label>
                    <div class="input-wrapper-home">
                        <i class="fas fa-user input-icon"></i>
                        <input 
                            type="text" 
                            id="nomeHome" 
                            class="input-home" 
                            placeholder="Digite seu novo nome"
                        >
                    </div>
                </div>

                <!-- Campo Email -->
                <!-- id: emailHome - para consumir API JS de validação e envio -->
                <div class="form-group-home">
                    <label for="emailHome" class="form-label-home">Novo Email</label>
                    <div class="input-wrapper-home">
                        <i class="fas fa-envelope input-icon"></i>
                        <input 
                            type="email" 
                            id="emailHome" 
                            class="input-home" 
                            placeholder="Digite seu novo email"
                        >
                    </div>
                </div>

                <!-- Campo Senha -->
                <!-- id: senhaHome - para consumir API JS de validação e envio -->
                <div class="form-group-home">
                    <label for="senhaHome" class="form-label-home">Nova Senha</label>
                    <div class="input-wrapper-home">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            id="senhaHome" 
                            class="input-home" 
                            placeholder="Digite sua nova senha"
                        >
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="form-actions">
                    <button type="submit" class="home-button save-button">
                        <i class="fas fa-save me-2"></i>Salvar Alterações
                    </button>

                    <a href="login" class="home-button login-button">
                        <i class="fas fa-sign-in-alt me-2"></i>Ir para Login
                    </a>
                </div>
            </form>
            <?php else: ?>
            <!-- Mensagem para Visitantes -->
            <div class="guest-message" id="guestMessage">
                <i class="fas fa-info-circle"></i>
                <p>Você está navegando como visitante. Registre-se ou faça login para atualizar seu perfil.</p>
                
                <div class="guest-actions">
                    <a href="<?= BASE_URL ?>" class="home-button register-button">
                        <i class="fas fa-user-plus me-2"></i>Registrar
                    </a>
                    <a href="login" class="home-button login-button">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/editarRegistro.js"></script>