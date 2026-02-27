document.getElementById('updateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nomeHome = document.getElementById('nomeHome').value;
    const emailHome = document.getElementById('emailHome').value;
    const senhaHome = document.getElementById('senhaHome').value;

    const url = "/projetos/projeto_login/public/home";

    fetch('atualizarUsuario', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            nome: nomeHome, 
            senha: senhaHome, 
            email: emailHome
        })
    }).then(response => {
        if (!response.ok) throw new Error('Falha no servidor');
        return response.json();
    })
    .then(data =>{
        alert('Alteração realizada com sucesso!');
        window.location.href = url;
    })
    .catch(erro => {
        console.error('Erro: ' + erro);
        alert("Ocorreu um erro ao alterar o usuário");
    });

})