<?php
require 'src/models/musicModel.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . $base . '/login');
    exit;
}

$titre = '';
$auteur = '';
$album = '';
$minutes = 3;
$secondes = 0;
$erreurs = [];

if (isset($_POST['titre'])) {
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $album = $_POST['album'];
    $minutes = $_POST['minutes'];
    $secondes = $_POST['secondes'];

    if (empty($titre) || strlen($titre) > 100) {
        $erreurs[] = 'Le titre est obligatoire (100 caractères max).';
    }
    if (empty($auteur) || strlen($auteur) > 100) {
        $erreurs[] = 'L’artiste est obligatoire (100 caractères max).';
    }
    if (strlen($album) > 100) {
        $erreurs[] = 'L’album ne doit pas dépasser 100 caractères.';
    }
    if (!is_numeric($minutes) || !is_numeric($secondes) || $minutes < 0 || $secondes < 0 || $secondes > 59) {
        $erreurs[] = 'Durée invalide (secondes entre 0 et 59).';
    }

    if (count($erreurs) == 0) {
        $duree = $minutes * 60 + $secondes;

        if (empty($album)) {
            $album = null;
        }

        addMusic($titre, $auteur, $duree, $album);

        header('Location: ' . $base . '/add-music?ajout=ok');
        exit;
    }
}

require 'src/views/addMusic.php';