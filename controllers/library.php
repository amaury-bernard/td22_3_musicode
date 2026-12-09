<?php

require 'models/musique.php';
require 'models/bibliotheque.php';

// Page réservée aux utilisateurs connectés
if(!isset($_SESSION['user'])){
    header('Location: '.$base.'/login');
    exit;
}

$id_utilisateur = $_SESSION['user']['id_utilisateur'];

if(!empty($_POST)){
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $id_musique = isset($_POST['id_musique']) ? (int) $_POST['id_musique'] : 0;

    if($id_musique > 0 && music_exists($id_musique)){
        if($action == 'add'){
            if(add_to_library($id_utilisateur, $id_musique)){
                $_SESSION['message'] = 'Musique ajoutée à votre bibliothèque.';
            }else{
                $_SESSION['message'] = 'Cette musique est déjà dans votre bibliothèque.';
            }
        }elseif($action == 'note'){
            $note = isset($_POST['note']) ? $_POST['note'] : '';
            if($note === ''){
                update_note($id_utilisateur, $id_musique, null);
                $_SESSION['message'] = 'Note supprimée.';
            }elseif(ctype_digit($note) && $note >= 0 && $note <= 5){
                update_note($id_utilisateur, $id_musique, (int) $note);
                $_SESSION['message'] = 'Note enregistrée.';
            }
        }elseif($action == 'remove'){
            remove_from_library($id_utilisateur, $id_musique);
            $_SESSION['message'] = 'Musique retirée de votre bibliothèque.';
        }
    }

    // Redirection pour éviter le renvoi du formulaire au rafraîchissement
    header('Location: '.$base.'/library');
    exit;
}

$musics = get_library($id_utilisateur);

$title = 'Ma bibliothèque';
require 'views/library.php';
