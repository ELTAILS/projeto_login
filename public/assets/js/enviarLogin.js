document.getElementById('loginForm').addEventListener('submit', function(e) {
    
    e.defaultPrevented();
    const emailLogin = document.getElementById('emailLogin').value;
    const senhaLogin = document.getElementById('senhaLogin').value;
    const url = "/projetos/projeto_login/public/home";

    fetch('registroUsuario', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            senha: senhaLogin, 
            email: emailLogin
        })
    }).then(response => response.json())
    .then(data =>{
        alert('Login realizado com sucesso!');
        window.location.href = url;
    })
    .catch(erro => {
        console.error('Erro: ' + erro);
        alert("Ocorreu um erro ao Logar");
    });

})