<?php
function format_duree(int $s): string {
    return sprintf("%02d'%02d\"", intdiv($s, 60), $s % 60);
}

function library_index(): void {
    require_login();                       
    $musics = library_get($_SESSION['user_id']);
    $flash = $_SESSION['flash'] ?? null;   
    unset($_SESSION['flash']);
    require __DIR__ . '/../views/Viewlibrary.php';
}

function library_rate_action(): void {
    require_login();
    $musicId = filter_input(INPUT_POST, 'music_id', FILTER_VALIDATE_INT);
    $note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 5],
    ]);
    if ($musicId && $note !== false && $note !== null) {
        library_rate($_SESSION['user_id'], $musicId, $note);
        $_SESSION['flash'] = 'Note mise à jour.';
    }
    header('Location: ' . url('/library'));
    exit;
}

function library_remove_action(): void {
    require_login();
    $musicId = filter_input(INPUT_POST, 'music_id', FILTER_VALIDATE_INT);
    if ($musicId) {
        library_remove($_SESSION['user_id'], $musicId);
        $_SESSION['flash'] = 'Musique retirée de votre bibliothèque.';
    }
    header('Location: /library');
    exit;
}