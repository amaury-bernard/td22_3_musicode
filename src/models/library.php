<?php
require_once __DIR__ . '/db.php';
function library_get(int $userId): array {
    $sql = "SELECT m.id_musique, m.titre, m.auteur, m.duree, m.album, c.note
            FROM collectionner c
            JOIN musique m ON m.id_musique = c.id_musique
            WHERE c.id_utilisateur = ?
            ORDER BY m.titre";
    $st = db()->prepare($sql);
    $st->execute([$userId]);
    return $st->fetchAll();
}

function library_add(int $userId, int $musicId): void {
    $st = db()->prepare("INSERT IGNORE INTO collectionner (id_utilisateur, id_musique) VALUES (?, ?)");
    $st->execute([$userId, $musicId]);
}

function library_remove(int $userId, int $musicId): void {
    $st = db()->prepare("DELETE FROM collectionner WHERE id_utilisateur = ? AND id_musique = ?");
    $st->execute([$userId, $musicId]);
}

function library_rate(int $userId, int $musicId, int $note): void {
    $st = db()->prepare("UPDATE collectionner SET note = ? WHERE id_utilisateur = ? AND id_musique = ?");
    $st->execute([$note, $userId, $musicId]);
}