<?php

namespace App\Controllers;

final class PagesController {
    public function reader(string $view){
        require_once __DIR__ . "/../Views/layouts/header.php";
        require_once __DIR__ . "/../Views/pages/$view.php";
        require_once __DIR__ . "/../Views/layouts/footer.php";
    }

    public function pageHome(): void {
        $this->reader('home');
    }

    public function pageLogin(): void {
        $this->reader('login');
    }

    public function pageResgistrar(): void {
        $this->reader('resgitrar');
    }

    public function esqueceuSenha(): void {
        $this->reader('novaSenha');
    }

    public function erro(): void {
        $this->reader('erro');
    }
}