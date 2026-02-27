<?php

namespace App\Controllers;

use App\Database\Conexao;
use App\Repository\UsuarioRepository;
use App\Services\UsuarioService;
use App\Helpers\Response;
use Exception;

class UsuarioController {
    private UsuarioService $service;

    public function __construct(){
        $conexao = new Conexao();
        $repo = new UsuarioRepository($conexao->getPdo());
        $this->service = new UsuarioService($repo);
    }

    public function registroUsuario(): void {
        
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            Response::jsonResponse(405,false,null,'Método invalido!');
        }

        $dados = json_decode(file_get_contents("php://input"), true);

        try {
            $usuario = $this->service->criarUsuario($dados);
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            Response::jsonResponse(201, true, null, 'Usuario cadastrado com sucesso!');
            exit;
        } catch (Exception $e) {
            Response::jsonResponse(400, false, null, 'Dados inválidos');
            exit;
        }
    }

    public function loginUsuario(): void {

        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            Response::jsonResponse(405,false,null,'Método invalido!');
            exit;
        }

        $dados = json_decode(file_get_contents("php://input"), true);

        // garantir que a sessão esteja ativa antes de setar valores
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if(!$dados || !isset($dados['email'], $dados['senha'])){
            Response::jsonResponse(400,false,null,'Dados inválidos');
            exit;
        }

        try {
            $usuario = $this->service->usuarioLogin($dados);
            session_regenerate_id(true);
            // definir sessão com informações completas
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];

            Response::jsonResponse(200,true,null,'Usuario logado com sucesso!');
            exit;
        } catch (Exception $e) {
            Response::jsonResponse(401,false,null,'Email ou senha inválidos');
            exit;
        }

    }

    public function atualizarUsuario(): void {
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            Response::jsonResponse(405,false,null,'Método invalido!');
            exit;
        }

        $dados = json_decode(file_get_contents("php://input"), true);

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $usuarioId = $_SESSION['usuario_id'] ?? null;

        if (!$usuarioId) {
            Response::jsonResponse(401, false, null, 'Usuário não autenticado');
            exit;
        }

        try {
            $this->service->atualizarUsuario($usuarioId, $dados);
            // atualizar sessão com novos dados
            $_SESSION['usuario_nome'] = $dados['nome'] ?? $_SESSION['usuario_nome'];
            $_SESSION['usuario_email'] = $dados['email'] ?? $_SESSION['usuario_email'];

            Response::jsonResponse(200, true, null, 'Informações atualizadas com sucesso!');
            exit;
        } catch (Exception $e) {
            Response::jsonResponse(400, false, null, 'Dados inválidos');
            exit;
        }
    }

    public function atualizarSenha(): void {
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            Response::jsonResponse(405,false,null,'Método invalido!');
            exit;
        }

        $dados = json_decode(file_get_contents("php://input"), true);

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $usuarioId = $_SESSION['usuario_id'] ?? null;

        if (!$usuarioId) {
            Response::jsonResponse(401, false, null, 'Usuário não autenticado');
            exit;
        }

        try {
            $this->service->atualizarSenha($usuarioId, $dados);
            Response::jsonResponse(200, true, null, 'Senha atualizada com sucesso!');
            exit;
        } catch (Exception $e) {
            Response::jsonResponse(400, false, null, 'Dados inválidos');
            exit;
        }
    }

    public function deslogarUsuario(): void {
        session_start();
        $_SESSION = array();
        session_destroy();

        header("Location: " . BASE_URL);
        exit;
    }

}