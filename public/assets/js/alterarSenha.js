document.getElementById('recoveryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const emailRecuperacao = document.getElementById('emailRecuperacao').value;
    const novaSenha = document.getElementById('novaSenha').value;
    const url = "/projetos/projeto_login/public/home";

    fetch('atualizarSenha', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            senha: novaSenha, 
            email: emailRecuperacao
        })
    }).then(response => {
        if (!response.ok) throw new Error('Login inválido');
        return response.json();
    })
    .then(data =>{
        alert('Senha alterada com sucesso!');
        window.location.href = url;
    })
    .catch(erro => {
        console.error('Erro: ' + erro);
        alert("Ocorreu um erro ao mudar a senha");
    });

})