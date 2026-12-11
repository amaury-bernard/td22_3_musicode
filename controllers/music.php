<?php

require 'models/musique.php';

$id = (int) $_GET['id'];

$music = get_music($id);

if(!$music){
    http_response_code(404);
    echo 'Musique introuvable';
    exit;
}

$title = $music['titre'];
require 'views/music.php';
