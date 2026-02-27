<?php

header('BASE_URL', "/projetos/projeto_login/public/");

if(session_status() === PHP_SESSION_NONE){
    session_start();
}