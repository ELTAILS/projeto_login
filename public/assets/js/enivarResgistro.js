document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nomeRegistro = document.getElementById('nomeRegistro').value;
    const emailRegistro = document.getElementById('emailRegistro').value;
    const senhaRegistro = document.getElementById('senhaRegistro').value;
    // console.log(nomeRegistro,emailRegistro,senhaRegistro)
    const url = "/projetos/projeto_login/public/home";

    fetch('registroUsuario', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            nome: nomeRegistro, 
            senha: senhaRegistro, 
            email: emailRegistro
        })
    }).then(response => {
        if (!response.ok) throw new Error('Falha no servidor');
        return response.json();
    })
    .then(data =>{
        alert('Cadastro realizado com sucesso!');
        window.location.href = url;
    })
    .catch(erro => {
        console.error('Erro: ' + erro);
        alert("Ocorreu um erro ao cadastrar");
    });

})