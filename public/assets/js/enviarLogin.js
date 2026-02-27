document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const emailLogin = document.getElementById('emailLogin').value;
    const senhaLogin = document.getElementById('senhaLogin').value;
    const url = "/projetos/projeto_login/public/home";

    fetch('loginUsuario', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            senha: senhaLogin, 
            email: emailLogin
        })
    }).then(response => {
        if (!response.ok) throw new Error('Login inválido');
        return response.json();
    })
    .then(data =>{
        alert('Login realizado com sucesso!');
        window.location.href = url;
    })
    .catch(erro => {
        console.error('Erro: ' + erro);
        alert("Ocorreu um erro ao Logar");
    });

})