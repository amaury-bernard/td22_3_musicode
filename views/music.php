<?php require 'views/header.php'; ?>

<div class="mx-auto flex w-full max-w-[768px] flex-col gap-4">
    <a href="<?php echo $base; ?>/musics" class="self-start text-[13.6px] text-slate-500 hover:text-slate-800">← Retour au catalogue</a>
    <article class="flex flex-col gap-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
        <h1 class="text-[28px] leading-9 font-semibold text-slate-900 sm:text-[34px] sm:leading-10"><?php echo htmlspecialchars($music['titre']); ?></h1>
        <p class="text-[17px] leading-7 text-slate-600">Par <?php echo htmlspecialchars($music['auteur']); ?></p>
        <?php if(!empty($music['album'])): ?>
            <p class="pt-4 text-[13.7px] text-slate-500">Album : <?php echo htmlspecialchars($music['album']); ?></p>
        <?php endif; ?>
        <p class="pt-2 text-sm text-slate-500">Durée : <?php echo format_duree($music['duree']); ?></p>
        <?php if(isset($_SESSION['user'])): ?>
            <div class="pt-9">
                <form method="post" action="<?php echo $base; ?>/library">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id_musique" value="<?php echo $music['id_musique']; ?>">
                    <button type="submit" class="cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 px-5 py-2 text-[15.4px] leading-6 font-medium text-white hover:brightness-105">Ajouter à ma bibliothèque</button>
                </form>
            </div>
        <?php endif; ?>
    </article>
</div>

<?php require 'views/footer.php'; ?>
