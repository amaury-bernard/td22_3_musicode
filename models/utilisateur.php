<?php

function get_user_by_email($email){
    $db = getBdd();
    $req = $db->prepare('SELECT * FROM utilisateur WHERE email = ?');
    $req->execute(array($email));
    return $req->fetch(PDO::FETCH_ASSOC);
}

function add_user($nom_affichage, $email, $mot_de_passe){
    $db = getBdd();
    $req = $db->prepare('INSERT INTO utilisateur (nom_affichage, email, mot_de_passe) VALUES (?, ?, ?)');
    $req->execute(array($nom_affichage, $email, password_hash($mot_de_passe, PASSWORD_DEFAULT)));
}

function update_nom($id_utilisateur, $nom_affichage){
    $db = getBdd();
    $req = $db->prepare('UPDATE utilisateur SET nom_affichage = ? WHERE id_utilisateur = ?');
    $req->execute(array($nom_affichage, $id_utilisateur));
}

function update_mot_de_passe($id_utilisateur, $mot_de_passe){
    $db = getBdd();
    $req = $db->prepare('UPDATE utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ?');
    $req->execute(array(password_hash($mot_de_passe, PASSWORD_DEFAULT), $id_utilisateur));
}
