<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Pengaturan Cookie" />
    <div class="min-h-screen bg-background text-on-background font-body-md py-12 px-6">
        <div class="max-w-3xl mx-auto bg-surface border border-border-subtle rounded-xl p-8 shadow-sm">
            <div class="mb-8">
                <Link :href="route('home')" class="text-primary hover:opacity-80 flex items-center gap-2 text-sm font-bold">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Kembali ke Beranda
                </Link>
            </div>
            
            <h1 class="text-3xl font-h3 text-primary mb-6">Pengaturan Cookie</h1>
            <div class="space-y-4 text-text-secondary">
                <p>Terakhir diperbarui: Juli 2026</p>
                <p>Kateringku menggunakan teknologi cookie untuk meningkatkan pengalaman penggunaan website ini.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">1. Apa itu Cookie?</h2>
                <p>Cookie adalah file kecil yang disimpan di perangkat Anda saat Anda mengunjungi situs kami. File ini membantu kami mengingat preferensi dan pengaturan Anda (misalnya: mode terang/gelap).</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">2. Cookie yang Digunakan</h2>
                <p>Kami hanya menggunakan cookie esensial yang diperlukan untuk berfungsinya website, seperti penyimpanan tema UI (Terang/Gelap) dan sesi login Anda.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">3. Mengelola Cookie</h2>
                <p>Anda dapat mengelola atau menghapus cookie kapan saja melalui pengaturan peramban (browser) Anda. Namun, harap diperhatikan bahwa menonaktifkan cookie esensial dapat mempengaruhi fitur tertentu dari situs ini.</p>
            </div>
        </div>
    </div>
</template>
