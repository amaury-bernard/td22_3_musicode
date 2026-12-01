<?php
// Page de test : assemble les morceaux de la maquette
require __DIR__ . '/../views/partials/head.php';
require __DIR__ . '/../views/partials/header-visiteur.php';
?>
<main class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-4 pt-8 pb-16">
    <?php require __DIR__ . '/../views/pages/login.php'; ?>
</main>
<?php
require __DIR__ . '/../views/partials/footer.php';
require __DIR__ . '/../views/partials/foot.php';
