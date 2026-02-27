<?php

use App\Controllers\PagesController;
use App\Controllers\UsuarioController;

define('BASE_URL', "/projetos/projeto_login/public/");

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__ . "/../vendor/autoload.php";

$url = $_GET['url'] ?? '/';
$url = trim($url, '/');

$usuarioController = new UsuarioController;
$pagesController = new PagesController;

switch($url) {
    //Paginas
    case '':
        $pagesController->pageResgistrar();
        break;
    case 'login':
        $pagesController->pageLogin();
        break;
    case 'esqueceuSenha':
        $pagesController->esqueceuSenha();
        break;
    case 'home':
        $pagesController->pageHome();
        break;
    //Funçoes usuario
    case 'registroUsuario':
        $usuarioController->registroUsuario();
        break;
    case 'loginUsuario';
        $usuarioController->loginUsuario();
        break;
    case 'deslogarUsuario':
        $usuarioController->deslogarUsuario();
        break;
    case 'atualizarUsuario':
        $usuarioController->atualizarUsuario();
        break;
    case 'atualizarSenha':
        $usuarioController->atualizarSenha();
        break;
    default:
        $pagesController->erro();
        break;
}