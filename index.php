<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

session_start();

require 'models/connexion.php';

//temporaire, le login marche juste pas encore 
$_SESSION['user'] = 1;

$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if(isset($_GET['page']) && !empty($_GET['page'])){
    $page = $_GET['page'];
}else{
    $page = 'musics';
}

if($page == 'login'){
    $title = 'Connexion';
    require 'views/login.php';
}elseif($page == 'register'){
    $title = 'Inscription';
    require 'views/register.php';

}elseif($page == 'add-music'){
    $title = 'Nouvelle musique';
    require 'controllers/addMusic.php';
}else{
    http_response_code(404);
    echo 'Page introuvable';
}
