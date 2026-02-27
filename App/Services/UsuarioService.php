<?php

namespace App\Services;

use App\Repository\UsuarioRepository;
use InvalidArgumentException;

class UsuarioService {
    public function __construct(private UsuarioRepository $repo){}

    public function criarUsuario(array $dados): array {
        $nome = trim($dados['nome'] ?? '');
        $email = filter_var($dados['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $senha = trim($dados['senha'] ?? '');

        if (!$nome || !$email || !$senha) {
            throw new InvalidArgumentException("Dados inválidos");
        }

        if ($this->repo->buscarPorEmail($email)) {
            throw new InvalidArgumentException("Email já cadastrado");
        }

        if (strlen($senha) < 6) {
            throw new InvalidArgumentException("A senha tem que ter no mínimo 6 caracteres");
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $id = $this->repo->criarUsuario($nome, $email, $senha_hash);

        return [
            'id' => $id,
            'nome' => $nome,
            'email' => $email
        ];
    }

    public function usuarioLogin(array $dados): array {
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

        // não definimos sessão aqui, deixaremos o controller cuidar disso
        return $usuario;
    }

    public function atualizarUsuario(int $id, array $dados): void {
        $nome = trim($dados['nome'] ?? '');
        $email = filter_var($dados['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $senha = trim($dados['senha'] ?? '');

        if (!$nome || !$email || !$senha) {
            throw new InvalidArgumentException("Dados inválidos");
        }

        $usuarioExistente = $this->repo->buscarPorEmail($email);
        if ($usuarioExistente && $usuarioExistente['id'] !== $id) {
            throw new InvalidArgumentException("Email já cadastrado por outro usuário");
        }

        if (strlen($senha) < 6) {
            throw new InvalidArgumentException("A senha tem que ter no mínimo 6 caracteres");
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $this->repo->atualizarUsuario($id, $nome, $email, $senha_hash);
    }

    public function atualizarSenha(int $id, array $dados): void {
        $senha = trim($dados['senha'] ?? '');

        if (!$senha) {
            throw new InvalidArgumentException("Senha inválida");
        }

        if (strlen($senha) < 6) {
            throw new InvalidArgumentException("A senha tem que ter no mínimo 6 caracteres");
        }

        $usuario = $this->repo->buscarPorId($id);
        if (!$usuario) {
            throw new InvalidArgumentException("Usuário não encontrado");
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $this->repo->atualizarSenha($usuario['email'], $senha_hash);
    }

}