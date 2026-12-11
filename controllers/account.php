<?php

require 'models/utilisateur.php';

//page reservee aux utilisateurs connectes
if(!isset($_SESSION['user'])){
    header('Location: '.$base.'/login');
    exit;
}

$error = '';
$nom = $_SESSION['user']['nom_affichage'];

if(!empty($_POST)){
    $nom = trim($_POST['nom']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    if(empty($nom)){
        $error = 'Le nom d’affichage est obligatoire.';
    }elseif(!empty($mot_de_passe) && strlen($mot_de_passe) < 8){
        $error = 'Le mot de passe doit contenir au moins 8 caractères.';
    }elseif($mot_de_passe != $confirmation){
        $error = 'Les mots de passe ne correspondent pas.';
    }else{
        update_nom($_SESSION['user']['id_utilisateur'], $nom);
        $_SESSION['user']['nom_affichage'] = $nom;

        //on change le mot de passe que s'il a ete rempli
        if(!empty($mot_de_passe)){
            update_mot_de_passe($_SESSION['user']['id_utilisateur'], $mot_de_passe);
        }

        $_SESSION['message'] = 'Votre compte a été mis à jour.';
        header('Location: '.$base.'/account');
        exit;
    }
}

$title = 'Mon compte';
require 'views/account.php';
