<?php

function db(){
    $dsn = 'mysql:dbname='.$_ENV['BDD_NAME'].';host='.$_ENV['BDD_HOST'].';charset=utf8mb4';
    $user = $_ENV['BDD_USER'];
    $password = $_ENV['BDD_PASSWORD'];
    return new PDO($dsn, $user, $password);
}
