<?php

namespace App\Services;

use App\Repository\UsuarioRepository;
use InvalidArgumentException;

class UsuarioService {
    public function __construct(private UsuarioRepository $repo){}

    public function criarUsuario(array $dados): void {
        $nome = trim($dados['nome'] ?? '');
        $email = filter_var($dados['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $senha = trim($dados['senha'] ?? '');

        if(!$nome || !$email || !$senha){
            throw new InvalidArgumentException("Dados Invalidos!");
        }

        if($this->repo->buscarPorEmail($email)){
            throw new InvalidArgumentException("Email já cadatrado");
        }

        if(strlen($senha) < 6){
            throw new InvalidArgumentException("A senha tem que ter no minimo 6 caracteres");
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $this->repo->criarUsuaio($nome,$email,$senha_hash);

    }

    public function usuarioLogin(array $dados): void {
        $email = filter_var($dados['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $senha = $dados['senha'] ?? '';
        
        if(!$email || !$senha){
            throw new InvalidArgumentException("Email ou senha inválidos");
        }

        $usuario = $this->repo->buscarPorEmail($email);

        if(!$usuario){
            throw new InvalidArgumentException('Email não encontrado!');
        }

        if(!password_verify($senha, $usuario['senha'])){
            throw new InvalidArgumentException('Senha incorreta!');
        }

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];

    }

    

}