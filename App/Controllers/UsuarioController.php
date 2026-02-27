<?php

namespace App\Controllers;

use App\Database\Conexao;
use App\Repository\UsuarioRepository;
use App\Services\UsuarioService;

class UsuarioController {
    private UsuarioService $service;

    public function __construct(){
        $conexao = new Conexao();
        $repo = new UsuarioRepository($conexao->getPdo());
        $this->service = new UsuarioService($repo);
    }

    

}