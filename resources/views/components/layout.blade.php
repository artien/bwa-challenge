@props(['title'])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-head :$title />
</head>
<body>
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:m-2 focus:bg-white focus:p-3">Langsung ke isi</a>

    <header class="bg-shade text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-8 gap-y-1 px-4 py-3 sm:px-6">
            <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 text-lg font-bold">
                <img src="/favicon.svg" alt="" width="30" height="30" class="rounded-md ring-1 ring-white/30">
                Teduh Properti
            </a>

            <nav aria-label="Menu utama" class="order-last flex w-full gap-6 sm:order-none sm:w-auto">
                @foreach (['dashboard' => 'Dashboard', 'reports.index' => 'Laporan sewa'] as $name => $label)
                    @if (Route::has($name))
                        @php($active = request()->routeIs($name === 'dashboard' ? 'dashboard' : 'reports.*'))
                        <a href="{{ route($name) }}" @if ($active) aria-current="page" @endif
                            @class(['flex min-h-11 items-center border-b-3 font-semibold', 'border-lamp' => $active, 'border-transparent text-white/80 hover:text-white' => ! $active])>{{ $label }}</a>
                    @endif
                @endforeach
            </nav>

            <div class="ml-auto flex items-center gap-4">
                <p class="hidden text-right text-sm leading-tight sm:block">
                    <span class="block font-semibold">{{ auth()->user()->name }}</span>
                    <span class="text-white/80">{{ auth()->user()->role->label() }}</span>
                </p>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="min-h-11 rounded-md border border-white/40 px-3 text-sm font-semibold hover:bg-white/10">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main id="konten" class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        @if (session('success'))
            <p role="status" class="mb-6 rounded-md border-l-4 border-shade bg-leaf-pale px-4 py-3 font-medium">{{ session('success') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
