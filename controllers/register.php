<?php

require 'models/utilisateur.php';

$error = '';

if(!empty($_POST)){
    $nom = htmlspecialchars(trim($_POST['nom']));
    $email = htmlspecialchars(trim($_POST['email']));
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    if(empty($nom) || empty($email) || empty($mot_de_passe)){
        $error = 'Tous les champs sont obligatoires.';
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = 'Adresse e-mail invalide.';
    }elseif(strlen($mot_de_passe) < 8){
        $error = 'Le mot de passe doit contenir au moins 8 caractères.';
    }elseif($mot_de_passe != $confirmation){
        $error = 'Les mots de passe ne correspondent pas.';
    }elseif(get_user_by_email($email)){
        $error = 'Cette adresse e-mail est déjà utilisée.';
    }else{
        add_user($nom, $email, $mot_de_passe);

        $_SESSION['message'] = 'Compte créé, vous pouvez vous connecter.';
        header('Location: '.$base.'/login');
        exit;
    }
}

$title = 'Inscription';
require 'views/register.php';
