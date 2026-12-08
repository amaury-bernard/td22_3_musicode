<?php
function getBdd()
{
    $host = $_ENV['BDD_HOST'];
    $dbname = $_ENV['BDD_NAME'];
    $user = $_ENV['BDD_USER'];
    $password = $_ENV['BDD_PASSWORD'];

    // Connexion à la BDD
    $bdd = new PDO('mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8', $user, $password);

    return $bdd;
}