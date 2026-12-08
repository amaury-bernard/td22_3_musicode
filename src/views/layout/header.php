<?php
$connected = is_logged_in();
$current   = $GLOBALS['path'] ?? '';
$link      = 'text-[13.6px] text-slate-800 underline-offset-4 hover:underline';
$active    = 'text-[13.6px] text-slate-800 underline underline-offset-4';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Musicode</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('/style.css') ?>">
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-sm text-slate-900 antialiased">

<header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
  <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
    <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= url('/musics') ?>">
      <svg class="block size-10" viewBox="0 0 40 40" aria-hidden="true">
        <rect width="40" height="40" rx="10" fill="#0f172a"/>
        <path d="M16 12l12 8-12 8z" fill="#fff"/>
      </svg>
      <span>Musicode</span>
    </a>

    <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
      <a class="<?= str_starts_with($current, '/musics') ? $active : $link ?>" href="<?= url('/musics') ?>">Catalogue</a>
      <?php if ($connected): ?>
        <a class="<?= $link ?>" href="<?= url('/musics/new') ?>">Ajouter une musique</a>
        <a class="<?= $current === '/library' ? $active : $link ?>" href="<?= url('/library') ?>">Ma bibliothèque</a>
        <a class="<?= $current === '/account' ? $active : $link ?>" href="<?= url('/account') ?>">Mon compte</a>
        <form method="post" action="<?= url('/logout') ?>">
          <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
        </form>
      <?php else: ?>
        <a class="<?= $current === '/login' ? $active : $link ?>" href="<?= url('/login') ?>">Connexion</a>
        <a class="<?= $current === '/register' ? $active : $link ?>" href="<?= url('/register') ?>">Inscription</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="mx-auto flex w-full max-w-[1120px] flex-1 flex-col gap-6 px-4 pt-8 pb-16">