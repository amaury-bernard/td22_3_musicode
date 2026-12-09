<?php

// Musiques de la bibliothèque d'un utilisateur (table "collectionner")
function get_library($id_utilisateur){
    $db = getBdd();
    $req = $db->prepare('SELECT m.*, c.note FROM musique m
                         INNER JOIN collectionner c ON c.id_musique = m.id_musique
                         WHERE c.id_utilisateur = ?
                         ORDER BY m.titre');
    $req->execute(array($id_utilisateur));
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function music_exists($id_musique){
    $db = getBdd();
    $req = $db->prepare('SELECT COUNT(*) FROM musique WHERE id_musique = ?');
    $req->execute(array($id_musique));
    return $req->fetchColumn() > 0;
}

// INSERT IGNORE : pas d'erreur si la musique est déjà dans la bibliothèque
function add_to_library($id_utilisateur, $id_musique){
    $db = getBdd();
    $req = $db->prepare('INSERT IGNORE INTO collectionner (id_utilisateur, id_musique) VALUES (?, ?)');
    $req->execute(array($id_utilisateur, $id_musique));
    return $req->rowCount() > 0;
}

function remove_from_library($id_utilisateur, $id_musique){
    $db = getBdd();
    $req = $db->prepare('DELETE FROM collectionner WHERE id_utilisateur = ? AND id_musique = ?');
    $req->execute(array($id_utilisateur, $id_musique));
}

// $note : entier de 0 à 5, ou null pour effacer la note
function update_note($id_utilisateur, $id_musique, $note){
    $db = getBdd();
    $req = $db->prepare('UPDATE collectionner SET note = ? WHERE id_utilisateur = ? AND id_musique = ?');
    $req->execute(array($note, $id_utilisateur, $id_musique));
}
