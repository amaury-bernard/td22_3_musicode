<?php

require 'models/utilisateur.php';

$error = '';

if(!empty($_POST)){
    $email = htmlspecialchars(trim($_POST['email']));
    $mot_de_passe = $_POST['mot_de_passe'];

    $user = get_user_by_email($email);

    // password_verify compare le mot de passe tapé avec le hash de la base
    if($user && password_verify($mot_de_passe, $user['mot_de_passe'])){
        $_SESSION['user'] = array(
            'id_utilisateur' => $user['id_utilisateur'],
            'nom_affichage' => $user['nom_affichage']
        );
        $_SESSION['message'] = 'Vous êtes connecté en tant que '.$user['nom_affichage'].'.';
        header('Location: '.$base.'/login');
        exit;
    }else{
        $error = 'Adresse e-mail ou mot de passe incorrect.';
    }
}

$title = 'Connexion';
require 'views/login.php';
