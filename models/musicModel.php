<?php
function addMusic($titre, $auteur, $duree, $album)
{
    $bdd = getBdd();

    $sql = 'INSERT INTO musique (titre, auteur, duree, album) VALUES (?, ?, ?, ?)';
    $add_music_query = $bdd->prepare($sql);
    $add_music_query->execute([$titre, $auteur, $duree, $album]);
}