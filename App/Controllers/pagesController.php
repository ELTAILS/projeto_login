<?php

namespace App\Controllers;

final class PagesController {
    public function reader(string $view, string $titulo){
        $nome = $titulo;
        require_once __DIR__ . "/../Views/layouts/header.php";
        require_once __DIR__ . "/../Views/pages/$view.php";
        require_once __DIR__ . "/../Views/layouts/footer.php";
    }

    public function pageHome(): void {
        $this->reader('home','Pagina principal');
    }

    public function pageLogin(): void {
        $this->reader('login','Faça seu login');
    }

    public function pageResgistrar(): void {
        $this->reader('resgitrar','Faça seu registro');
    }

    public function esqueceuSenha(): void {
        $this->reader('novaSenha','Nova senha');
    }

    public function erro(): void {
        $this->reader('erro','ERRO 404');
    }
}