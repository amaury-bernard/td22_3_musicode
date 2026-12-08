<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?> · Musicode</title>
    <link rel="icon" href="<?php echo $base; ?>/src/assets/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-sm text-slate-900 antialiased">

<header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
    <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
        <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?php echo $base; ?>/musics">
            <img class="block size-10" src="<?php echo $base; ?>/src/assets/logo.svg" width="40" height="40" alt="">
            <span>Musicode</span>
        </a>
        <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
            <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?php echo $base; ?>/musics">Catalogue</a>
            <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?php echo $base; ?>/login">Connexion</a>
            <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="<?php echo $base; ?>/register">Inscription</a>
        </nav>
    </div>
</header>

<main class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-4 pt-8 pb-16">
