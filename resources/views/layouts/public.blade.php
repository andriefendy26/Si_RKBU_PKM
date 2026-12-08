<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Form RKBU' }}</title>

    @filamentStyles
    @vite('resources/css/filament/admin/theme.css')
</head>

<body class="min-h-full bg-gradient-to-br from-slate-50 via-white to-emerald-50 text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col">

        {{-- Top bar --}}
        <header class="border-b border-slate-200/70 bg-white/70 backdrop-blur">
            <div class="mx-auto flex max-w-3xl items-center gap-3 px-4 py-4 sm:px-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6M7.5 3h9A1.5 1.5 0 0 1 18 4.5v15a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 19.5v-15A1.5 1.5 0 0 1 7.5 3Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold leading-tight text-slate-900">Form RKBU</p>
                    <p class="text-xs text-slate-500">Rencana Kebutuhan Barang Unit</p>
                </div>
            </div>
        </header>

        {{-- Konten --}}
        <main class="flex-1 px-4 py-8 sm:px-6 sm:py-12">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="py-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} &middot; Form RKBU
        </footer>
    </div>

    @livewire('notifications')
    @filamentScripts
</body>
</html>