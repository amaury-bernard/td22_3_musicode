<?php require __DIR__ . '/layout/header.php'; ?>

<?php if ($flash): ?>
  <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm" role="status">
    <?= htmlspecialchars($flash) ?>
  </div>
<?php endif; ?>

<div class="flex flex-col gap-1">
  <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ma bibliothèque</h1>
  <p class="text-[15px] leading-6 text-slate-500">Gérez vos morceaux préférés et ajustez vos notes.</p>
</div>

<?php if (empty($musics)): ?>
  <p class="text-[15px] leading-6 text-slate-500">
    Votre bibliothèque est vide.
    <a href="<?= url('/musics') ?>" class="text-[13.7px] text-sky-600 hover:underline">Parcourir le catalogue</a>
  </p>
<?php else: ?>
  <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($musics as $m): ?>
      <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
        <h2 class="text-[19px] leading-7 font-semibold">
          <a class="text-slate-900 hover:text-sky-700" href="<?= url('/musics/' . (int)$m['id_musique']) ?>">
            <?= htmlspecialchars($m['titre']) ?>
          </a>
        </h2>
        <p class="text-[13.6px] text-slate-500">
          <?= htmlspecialchars($m['auteur']) ?> · Album : <?= htmlspecialchars($m['album'] ?? '—') ?>
        </p>
        <p class="pt-2 text-xs text-slate-400">Durée : <?= format_duree((int)$m['duree']) ?></p>

        <form method="post" action="<?= url('/library/rate') ?>" class="flex flex-wrap items-center gap-3 pt-3">
          <input type="hidden" name="music_id" value="<?= (int)$m['id_musique'] ?>">
          <label for="note-<?= (int)$m['id_musique'] ?>" class="text-[13.6px] text-slate-600">Note</label>
          <input type="number" id="note-<?= (int)$m['id_musique'] ?>" name="note" min="0" max="5" step="1"
                 value="<?= $m['note'] === null ? '' : (int)$m['note'] ?>"
                 class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
          <button type="submit" class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre à jour</button>
        </form>

        <form method="post" action="<?= url('/library/remove') ?>" class="pt-3">
          <input type="hidden" name="music_id" value="<?= (int)$m['id_musique'] ?>">
          <button type="submit" class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer de ma bibliothèque</button>
        </form>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>