<div class="mx-auto w-full max-w-3xl">

    @if ($terkirim)
        {{-- ── Halaman sukses ─────────────────────────────── --}}
        <div class="rounded-2xl bg-white p-8 text-center shadow-xl ring-1 ring-slate-200/70 sm:p-12">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>

            <h2 class="mt-6 text-2xl font-bold text-slate-900">Terima kasih!</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                Data RKBU Anda sudah berhasil tercatat. Anda dapat mengisi barang lain
                dengan menekan tombol di bawah.
            </p>

            <div class="mt-8">
                <x-filament::button wire:click="isiLagi" size="lg" icon="heroicon-o-plus">
                    Isi Lagi
                </x-filament::button>
            </div>
        </div>
    @else
        {{-- ── Judul halaman ──────────────────────────────── --}}
        <div class="mb-6 text-center sm:mb-8">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Pengajuan Kebutuhan Barang
            </h1>
            <p class="mx-auto mt-2 max-w-xl text-sm text-slate-500">
                Isi data secara bertahap. Setiap langkah akan diperiksa sebelum Anda
                dapat melanjutkan.
            </p>
        </div>

        {{-- ── Kartu form ─────────────────────────────────── --}}
        <div class="rounded-2xl bg-white p-5 shadow-xl ring-1 ring-slate-200/70 sm:p-8">
            <form wire:submit="save">
                {{ $this->form }}
            </form>

            <div wire:loading wire:target="save"
                class="mt-4 text-center text-sm text-slate-500">
                Menyimpan data...
            </div>
        </div>

        <p class="mt-4 text-center text-xs text-slate-400">
            Data yang Anda kirim akan digunakan untuk perencanaan kebutuhan barang.
        </p>
    @endif

    <x-filament-actions::modals />
</div>