<x-layouts.app title="Dashboard Admin">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-2">
        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
            <h1 class="text-xl font-semibold text-stone-900 dark:text-stone-100">
                Selamat Datang di Dashboard Admin {{ config('app.name', 'Seduh') }}
            </h1>
            <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                Halo, {{ auth()->user()->name }}. Panel ringkasan penjualan, pesanan, dan katalog akan dilengkapi pada fase berikutnya.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Peran Aktif</p>
                <p class="mt-2 text-lg font-semibold text-[#6F4E37] dark:text-amber-300">{{ auth()->user()->role->label() }}</p>
            </div>
            <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Status Sistem</p>
                <p class="mt-2 text-lg font-semibold text-stone-900 dark:text-stone-100">Siap Dikonfigurasi</p>
            </div>
            <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-xs dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Mata Uang & Zona Waktu</p>
                <p class="mt-2 text-lg font-semibold text-stone-900 dark:text-stone-100">IDR · {{ config('app.timezone') }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>
