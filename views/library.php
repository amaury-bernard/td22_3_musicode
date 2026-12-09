<?php require 'views/header.php'; ?>

<!-- Titre de page (simple) -->
<div class="flex flex-col gap-1">
    <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ma bibliothèque</h1>
    <p class="text-[15px] leading-6 text-slate-500">Gérez vos morceaux préférés et ajustez vos notes.</p>
</div>

<!-- Alerte (message flash) -->
<?php if(isset($_SESSION['message'])): ?>
    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm" role="status"><?php echo htmlspecialchars($_SESSION['message']); ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if(empty($musics)): ?>

    <!-- État vide -->
    <p class="text-[15px] leading-6 text-slate-500">Votre bibliothèque est vide. <a href="<?php echo $base; ?>/musics" class="text-[13.7px] text-sky-600 hover:underline">Parcourir le catalogue</a></p>

<?php else: ?>

    <div class="grid gap-6 sm:grid-cols-2">

        <?php foreach($musics as $music): ?>

            <!-- Carte bibliothèque -->
            <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
                <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="<?php echo $base; ?>/musics/<?php echo $music['id_musique']; ?>"><?php echo htmlspecialchars($music['titre']); ?></a></h2>
                <p class="text-[13.6px] text-slate-500">
                    <?php echo htmlspecialchars($music['auteur']); ?>
                    <?php if(!empty($music['album'])): ?> · Album : <?php echo htmlspecialchars($music['album']); ?><?php endif; ?>
                </p>
                <p class="pt-2 text-xs text-slate-400">Durée : <?php echo format_duree($music['duree']); ?></p>

                <form method="post" action="<?php echo $base; ?>/library" class="flex flex-wrap items-center gap-3 pt-3">
                    <input type="hidden" name="action" value="note">
                    <input type="hidden" name="id_musique" value="<?php echo $music['id_musique']; ?>">
                    <label for="note-<?php echo $music['id_musique']; ?>" class="text-[13.6px] text-slate-600">Note</label>
                    <input type="number" id="note-<?php echo $music['id_musique']; ?>" name="note" min="0" max="5" step="1" value="<?php echo $music['note'] !== null ? (int) $music['note'] : ''; ?>" class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
                    <button type="submit" class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre à jour</button>
                </form>

                <form method="post" action="<?php echo $base; ?>/library" class="pt-3">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="id_musique" value="<?php echo $music['id_musique']; ?>">
                    <button type="submit" class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer de ma bibliothèque</button>
                </form>
            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<?php require 'views/footer.php'; ?>
