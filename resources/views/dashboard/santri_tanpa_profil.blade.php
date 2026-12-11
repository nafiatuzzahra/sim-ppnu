<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Santri</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 py-12 text-center space-y-4">
        <div class="w-16 h-16 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto text-2xl">
            ⚠️
        </div>
        <h2 class="text-xl font-bold text-slate-800">Akun Anda Belum Ditautkan ke Data Santri</h2>
        <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
            Akun login Anda belum memiliki profil santri di sistem. Silakan hubungi Administrator Pondok untuk menghubungkan akun ini dengan Nomor Induk Santri (NIS) Anda.
        </p>
        <div class="pt-4">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('pondok.wa_admin')) }}" target="_blank" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-800 text-white font-bold text-sm shadow-sm hover:bg-emerald-900">
                Hubungi Admin via WhatsApp
            </a>
        </div>
    </div>
</x-app-layout>

