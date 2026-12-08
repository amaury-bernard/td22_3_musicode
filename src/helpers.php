<?php
// Préfixe du sous-dossier (ex : /td22_3_musicode/public avec Apache, vide avec php -S)
define('BASE_PATH', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

function url(string $path): string {
    return BASE_PATH . $path;
}

function redirect(string $path): never {
    header('Location: ' . url($path));
    exit;
}

function request_path(): string {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (BASE_PATH !== '' && str_starts_with($path, BASE_PATH)) {
        $path = substr($path, strlen(BASE_PATH));
    }
    return rtrim($path, '/') ?: '/';
}

function format_duree(int $secondes): string {
    return sprintf("%02d'%02d\"", intdiv($secondes, 60), $secondes % 60);
}