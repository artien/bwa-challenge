@props(['title'])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-head :$title />
</head>
<body>
    <main class="mx-auto flex min-h-dvh max-w-lg flex-col items-start justify-center px-5 py-12">
        <img src="/favicon.svg" alt="" width="48" height="48" class="mb-6">
        <h1>{{ $title }}</h1>
        <p class="mt-2 text-lg text-soft">{{ $slot }}</p>
        <a href="/dashboard" class="btn btn-primary mt-6">Kembali ke dashboard</a>
    </main>
</body>
</html>
