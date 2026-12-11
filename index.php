<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

session_start();

require 'models/connexion.php';

$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if(isset($_GET['page']) && !empty($_GET['page'])){
    $page = $_GET['page'];
}else{
    $page = 'musics';
}

if($page == 'login'){
    $title = "Connexion";
    require 'controllers/login.php';
}elseif($page == 'register'){
    $title = "Inscription";
    require 'controllers/register.php';
}elseif($page == 'logout'){
    $title = "Connexion";
    require 'controllers/logout.php';
}elseif($page == 'musics'){
    $title = "Catalogue";
    require 'controllers/musics.php';
}elseif($page == 'library'){
    $title = "Ma bibliothèque";
    require 'controllers/library.php';
}elseif($page == 'add-music'){
    $title = "Nouvelle musique";
    require 'controllers/addMusic.php';
}elseif($page == 'music'){
    $title = "Détails de la musique";
    require 'controllers/music.php';
}elseif($page == 'account'){
    $title = "Mon compte";
    require 'controllers/account.php';
}else{
    http_response_code(404);
    echo 'Page introuvable';
}
