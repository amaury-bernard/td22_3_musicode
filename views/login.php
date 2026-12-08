<?php require 'views/header.php'; ?>

<section class="mx-auto flex w-full max-w-[448px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
    <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Connexion</h1>

    <!-- Message de succès (gardé en session après une redirection) -->
    <?php if(isset($_SESSION['message'])): ?>
        <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm" role="status"><?php echo $_SESSION['message']; ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Message d'erreur du formulaire -->
    <?php if(!empty($error)): ?>
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo $base; ?>/login" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <label for="email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
            <input type="email" id="email" name="email" required autocomplete="email"
                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
        </div>
        <div class="flex flex-col gap-2">
            <label for="mot_de_passe" class="text-[13.6px] text-slate-700">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password"
                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
        </div>
        <button type="submit" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Se connecter</button>
    </form>

    <p class="text-[13.9px] text-slate-500">Pas encore de compte ? <a href="<?php echo $base; ?>/register" class="text-sky-600 hover:underline">Créer un compte</a>.</p>
</section>

<?php require 'views/footer.php'; ?>
