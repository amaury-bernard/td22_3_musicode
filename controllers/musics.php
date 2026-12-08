<?php

require 'models/musique.php';

$musics = get_musics();

$title = 'Catalogue';
require 'views/musics.php';
