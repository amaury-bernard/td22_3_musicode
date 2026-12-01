<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$base = '/td22_3_musicode';

if(isset($_GET['page']) && !empty($_GET['page'])){
    $page = $_GET['page'];
}else{
    $page = 'musics';
}

if($page == 'login'){
    $title = 'Connexion';
    require 'src/views/login.php';
}elseif($page == 'register'){
    $title = 'Inscription';
    require 'src/views/register.php';
}else{
    http_response_code(404);
    echo 'Page introuvable';
}
