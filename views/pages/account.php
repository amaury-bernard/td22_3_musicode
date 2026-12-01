<section class="mx-auto flex w-full max-w-[512px] flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
    <h1 class="text-[28.2px] leading-9 font-semibold text-slate-900">Mon compte</h1>
    <form method="post" action="#" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <label for="demo-acc-name" class="text-[13.6px] text-slate-700">Nom d’affichage</label>
            <input type="text" id="demo-acc-name" value="Guillaume MARCEL"
                   class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="flex flex-col gap-2">
                <label for="demo-acc-pw" class="text-[13.6px] text-slate-700">Nouveau mot de passe</label>
                <input type="password" id="demo-acc-pw"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                <p class="-mt-1 text-xs text-slate-500">Laissez vide pour conserver l’actuel.</p>
            </div>
            <div class="flex flex-col gap-2">
                <label for="demo-acc-pw2" class="text-[13.6px] text-slate-700">Confirmation</label>
                <input type="password" id="demo-acc-pw2"
                       class="h-[42px] w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[15.4px] text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
            </div>
        </div>
        <button type="button" class="w-full cursor-pointer rounded-lg bg-linear-to-r from-purple-400 to-pink-400 py-2 text-[15.5px] leading-6 font-medium text-white hover:brightness-105">Mettre à jour</button>
    </form>
</section>
