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
