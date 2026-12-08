<?php require 'src/views/header.php'; ?>

<div class="flex flex-col gap-1">
    <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Nouvelle musique</h1>
    <p class="text-[15px] leading-6 text-slate-500">Ajoutez un morceau au catalogue commun.</p>
</div>

<?php if (isset($_GET['ajout'])) { ?>
    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm" role="status">Musique ajoutée au catalogue.</div>
<?php } ?>

<?php foreach ($erreurs as $erreur) { ?>
    <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert"><?php echo htmlspecialchars($erreur); ?></div>
<?php } ?>

<form method="post" action="<?php echo $base; ?>/add-music" class="flex max-w-[768px] flex-col gap-6 pt-2">
    <div class="flex flex-col gap-2">
        <label for="titre" class="text-[13.6px] font-medium text-slate-700">Titre *</label>
        <input type="text" id="titre" name="titre" required maxlength="100" value="<?php echo htmlspecialchars($titre); ?>"
               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
    </div>
    <div class="flex flex-col gap-2">
        <label for="auteur" class="text-[13.6px] font-medium text-slate-700">Artiste *</label>
        <input type="text" id="auteur" name="auteur" required maxlength="100" value="<?php echo htmlspecialchars($auteur); ?>"
               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
    </div>
    <div class="flex flex-col gap-2">
        <label for="album" class="text-[13.6px] font-medium text-slate-700">Album</label>
        <input type="text" id="album" name="album" maxlength="100" placeholder="Optionnel" value="<?php echo htmlspecialchars($album); ?>"
               class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 placeholder:text-gray-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
    </div>
    <fieldset>
        <legend class="mb-3 text-[13.6px] font-medium text-slate-700">Durée *</legend>
        <div class="flex items-start gap-3">
            <div class="flex w-24 flex-col gap-1">
                <input type="number" name="minutes" min="0" max="999" required aria-label="Minutes" value="<?php echo htmlspecialchars($minutes); ?>"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                <span class="text-xs text-slate-400">Minutes</span>
            </div>
            <span class="pt-[7px] text-lg leading-7 text-slate-400" aria-hidden="true">:</span>
            <div class="flex w-24 flex-col gap-1">
                <input type="number" name="secondes" min="0" max="59" required aria-label="Secondes" value="<?php echo htmlspecialchars($secondes); ?>"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-base text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                <span class="text-xs text-slate-400">Secondes</span>
            </div>
        </div>
    </fieldset>
    <div class="pt-4">
        <button type="submit" class="cursor-pointer rounded-lg bg-sky-600 px-5 py-2 text-[15.3px] leading-6 text-white shadow-sm hover:bg-sky-700">Enregistrer la musique</button>
    </div>
</form>

<?php require 'src/views/footer.php'; ?>
