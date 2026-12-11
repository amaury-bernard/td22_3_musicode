<?php require 'views/header.php'; ?>

<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Catalogue des musiques</h1>
        <p class="text-[15px] leading-6 text-slate-500">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
    </div>
    <?php if(isset($_SESSION['user'])): ?>
        <a href="<?php echo $base; ?>/musics/create" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">
            <span class="text-lg leading-[18px]" aria-hidden="true">＋</span> Nouvelle musique
        </a>
    <?php endif; ?>
</div>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

    <?php foreach($musics as $music): ?>

        <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
            <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="<?php echo $base; ?>/musics/<?php echo $music['id_musique']; ?>"><?php echo htmlspecialchars($music['titre']); ?></a></h2>
            <p class="text-[13.6px] text-slate-500">
                <?php echo htmlspecialchars($music['auteur']); ?>
                <?php if(!empty($music['album'])): ?> · Album : <?php echo htmlspecialchars($music['album']); ?><?php endif; ?>
            </p>
            <p class="pt-2 text-xs text-slate-400">Durée : <?php echo format_duree($music['duree']); ?></p>
            <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                <a href="<?php echo $base; ?>/musics/<?php echo $music['id_musique']; ?>" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>

                <?php if(isset($_SESSION['user'])): ?>
                    <form method="post" action="<?php echo $base; ?>/library">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id_musique" value="<?php echo $music['id_musique']; ?>">
                        <button type="submit" class="cursor-pointer rounded-lg border border-sky-200 bg-sky-100 px-3 py-1 text-[13.7px] leading-5 text-sky-700 hover:brightness-95">Ajouter</button>
                    </form>
                <?php else: ?>
                    <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                <?php endif; ?>
            </div>
        </article>

    <?php endforeach; ?>

</div>

<?php require 'views/footer.php'; ?>
