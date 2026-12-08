<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

session_start();

require 'src/models/connexion.php';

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
}elseif($page == 'add-music'){
    $title = 'Nouvelle musique';
    require 'src/controllers/addMusic.php';
}else{
    http_response_code(404);
    echo 'Page introuvable';
}
