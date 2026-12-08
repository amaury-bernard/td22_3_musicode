<?php

function get_musics(){
    $db = getBdd();
    $req = $db->query('SELECT * FROM musique ORDER BY titre');
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

// 354 secondes => 05''54''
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
