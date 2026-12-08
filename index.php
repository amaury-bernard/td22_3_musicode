<?php

session_start();

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Connexion à la base (fonction db())
require 'models/db.php';

if(isset($_GET['page']) && !empty($_GET['page'])){
    $page = $_GET['page'];
}else{
    $page = 'musics';
}

if($page == 'login'){
    require 'controllers/login.php';
}elseif($page == 'register'){
    require 'controllers/register.php';
}elseif($page == 'logout'){
    require 'controllers/logout.php';
}elseif($page == 'musics'){
    require 'controllers/musics.php';
}else{
    http_response_code(404);
    echo 'Page introuvable';
}
