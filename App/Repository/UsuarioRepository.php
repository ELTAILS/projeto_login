<?php

namespace App\Repository;

use PDO;

class UsuarioRepository {
    public function __construct(private PDO $pdo){}
    
    public function criarUsuario(string $nome, string $email, string $senha): int {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', $senha);
        $stmt->execute();
        return (int) $this->pdo->lastInsertId();
    }

    public function buscarPorEmail(string $email): ?array {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function buscarPorId(int $id): ?array {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function atualizarUsuario(int $id, string $nome, string $email, string $senha): void {
        $sql = "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, atualizado_em	= NOW() WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', $senha);
        $stmt->execute();
    }

    public function atualizarSenha(string $email, string $senha): void {
        $sql = "UPDATE usuarios SET senha = :senha, atualizado_em = NOW() WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email',$email);
        $stmt->bindValue(':senha', $senha);
        $stmt->execute();
    }

}