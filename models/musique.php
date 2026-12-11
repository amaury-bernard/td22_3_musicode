<?php

function get_musics(){
    $db = getBdd();
    $req = $db->query('SELECT * FROM musique ORDER BY titre');
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function get_music($id_musique){
    $db = getBdd();
    $req = $db->prepare('SELECT * FROM musique WHERE id_musique = ?');
    $req->execute(array($id_musique));
    return $req->fetch(PDO::FETCH_ASSOC);
}

function format_duree($duree){
    $minutes = floor($duree / 60);
    $secondes = $duree % 60;
    if($minutes < 10){
        $minutes = '0'.$minutes;
    }
    if($secondes < 10){
        $secondes = '0'.$secondes;
    }
    return $minutes."''".$secondes."''";
}
