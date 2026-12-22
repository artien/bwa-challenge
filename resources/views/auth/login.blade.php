<!DOCTYPE html>
<html lang="id">
<head>
    <x-head title="Masuk" />
</head>
<body>
    <div class="grid min-h-dvh lg:grid-cols-[1.15fr_1fr]">
        <div class="hidden flex-col justify-between overflow-hidden bg-shade px-12 pt-12 text-white lg:flex">
            <p class="max-w-md text-4xl leading-tight font-bold tracking-tight text-balance">Setiap unit terpantau, dari satu tempat.</p>
            <div class="flex items-end gap-5" aria-hidden="true">
                <x-facade :total="16" :occupied="14" large />
                <x-facade :total="24" :occupied="19" large />
                <x-facade :total="20" :occupied="18" large />
            </div>
        </div>

        <main class="flex items-center justify-center px-5 py-12">
            <form method="post" action="{{ route('login') }}" class="w-full max-w-sm" novalidate>
                @csrf
                <img src="/favicon.svg" alt="" width="48" height="48" class="mb-6">
                <h1>Masuk ke Teduh Properti</h1>
                <p class="mt-2 text-soft">Pakai akun yang dibuatkan kantor untuk membuka laporan sewa.</p>

                <div class="mt-8">
                    <label for="email" class="mb-1.5 block font-semibold">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autofocus class="field"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    <x-error name="email" />
                </div>

                <div class="mt-5">
                    <label for="password" class="mb-1.5 block font-semibold">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" class="field"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <x-error name="password" />
                </div>

                <label class="mt-4 flex min-h-11 items-center gap-2.5">
                    <input type="checkbox" name="remember" value="1" class="size-5 accent-shade">
                    Tetap masuk di perangkat ini
                </label>

                <button class="btn btn-primary mt-4 w-full">Masuk</button>
            </form>
        </main>
    </div>
</body>
</html>
