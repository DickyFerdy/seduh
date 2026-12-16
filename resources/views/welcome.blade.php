<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => 'Beranda'])
    </head>
    <body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
        <header class="border-b border-stone-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-stone-900">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-[#6F4E37] text-white">
                        <x-app-logo-icon class="size-5 fill-current" />
                    </span>
                    <span class="text-lg tracking-tight">{{ config('app.name', 'Seduh') }}</span>
                </a>

                <nav class="flex items-center gap-3 text-sm font-medium">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="rounded-lg border border-stone-300 px-4 py-2 text-stone-700 transition hover:bg-stone-100"
                            >
                                Dashboard Admin
                            </a>
                        @endif

                        <a
                            href="{{ route('settings.profile') }}"
                            class="rounded-lg border border-stone-300 px-4 py-2 text-stone-700 transition hover:bg-stone-100"
                        >
                            Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="rounded-lg bg-[#6F4E37] px-4 py-2 text-white transition hover:bg-[#5C3D2E]"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-lg px-4 py-2 text-stone-700 transition hover:bg-stone-100"
                        >
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="rounded-lg bg-[#6F4E37] px-4 py-2 text-white transition hover:bg-[#5C3D2E]"
                            >
                                Daftar
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:py-20">
            <section class="rounded-2xl border border-stone-200 bg-white p-8 shadow-xs sm:p-12">
                <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">
                    Perlengkapan Seduh Kopi Rumahan
                </span>
                <h1 class="mt-4 max-w-2xl text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Nikmati ritual seduh kopi terbaik dari rumah bersama {{ config('app.name', 'Seduh') }}.
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-stone-600">
                    Temukan grinder, dripper V60, kettle leher angsa, timbangan presisi, dan biji kopi pilihan.
                    Katalog lengkap, keranjang belanja, dan pembayaran otomatis segera hadir.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @guest
                        <a
                            href="{{ route('register') }}"
                            class="rounded-lg bg-[#6F4E37] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#5C3D2E]"
                        >
                            Mulai Belanja
                        </a>
                        <a
                            href="{{ route('login') }}"
                            class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-100"
                        >
                            Masuk ke Akun
                        </a>
                    @else
                        <span class="rounded-lg bg-stone-100 px-4 py-2.5 text-sm text-stone-700">
                            Masuk sebagai <strong class="font-semibold text-stone-900">{{ auth()->user()->name }}</strong> ({{ auth()->user()->role->label() }})
                        </span>
                    @endguest
                </div>
            </section>
        </main>
    </body>
</html>
