<x-guest-layout>
    <main class="min-h-screen bg-slate-50 lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-emerald-950 lg:flex lg:flex-col lg:justify-between lg:p-14 xl:p-16">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(52,211,153,0.28),_transparent_38%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.20),_transparent_42%)]"></div>
            <div class="relative flex items-center gap-3 text-white">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-400 text-emerald-950">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <path d="M5 12l4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="text-xl font-semibold tracking-tight">TaskFlow</span>
            </div>

            <div class="relative max-w-xl">
                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.28em] text-emerald-300">Kelola dengan tenang</p>
                <h1 class="text-5xl font-semibold leading-[1.08] tracking-tight text-white xl:text-6xl">
                    Fokus pada tugas yang paling penting.
                </h1>
                <p class="mt-6 max-w-lg text-lg leading-8 text-emerald-100/80">
                    Atur pekerjaan, pantau progres, dan selesaikan target harian dalam satu tempat.
                </p>
            </div>

            <div class="relative flex items-center gap-3 text-sm text-emerald-100/70">
                <span class="h-px w-10 bg-emerald-400"></span>
                Rencanakan. Kerjakan. Selesaikan.
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path d="M5 12l4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <span class="text-xl font-semibold tracking-tight text-slate-900">TaskFlow</span>
                </div>

                <div>
                    <p class="text-sm font-semibold text-emerald-700">Selamat datang kembali</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Masuk ke akunmu</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Gunakan email dan kata sandi untuk melanjutkan.</p>
                </div>

                <x-auth-session-status class="mt-6" :status="session('status')" />

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form class="mt-8 space-y-5" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100"
                        />
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-slate-700">Kata sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100"
                        />
                    </div>

                    <label for="remember_me" class="inline-flex items-center gap-2.5">
                        <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                        <span class="text-sm text-slate-600">Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-emerald-700 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/20 transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        Masuk
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="mt-8 text-center text-sm text-slate-500">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Daftar sekarang</a>
                    </p>
                @endif
            </div>
        </section>
    </main>
</x-guest-layout>
