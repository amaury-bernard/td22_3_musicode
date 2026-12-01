<section class="mx-auto flex w-full max-w-[448px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
    <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Connexion</h1>
    <form method="post" action="#" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <label for="demo-login-email" class="text-[13.6px] text-slate-700">Adresse e-mail</label>
            <input type="email" id="demo-login-email" autocomplete="off"
                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
        </div>
        <div class="flex flex-col gap-2">
            <label for="demo-login-pw" class="text-[13.6px] text-slate-700">Mot de passe</label>
            <input type="password" id="demo-login-pw" autocomplete="off"
                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
        </div>
        <button type="button" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Se connecter</button>
    </form>
    <p class="text-[13.9px] text-slate-500">Pas encore de compte ? <a href="#" class="text-sky-600 hover:underline">Créer un compte</a>.</p>
</section>
