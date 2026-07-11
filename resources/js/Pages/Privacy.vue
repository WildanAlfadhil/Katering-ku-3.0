<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Kebijakan Privasi" />
    <div class="min-h-screen bg-background text-on-background font-body-md py-12 px-6">
        <div class="max-w-3xl mx-auto bg-surface border border-border-subtle rounded-xl p-8 shadow-sm">
            <div class="mb-8">
                <Link :href="route('home')" class="text-primary hover:opacity-80 flex items-center gap-2 text-sm font-bold">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Kembali ke Beranda
                </Link>
            </div>
            
            <h1 class="text-3xl font-h3 text-primary mb-6">Kebijakan Privasi</h1>
            <div class="space-y-4 text-text-secondary">
                <p>Terakhir diperbarui: Juli 2026</p>
                <p>Kami di Kateringku sangat menghargai privasi Anda. Dokumen ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">1. Pengumpulan Informasi</h2>
                <p>Kami mengumpulkan informasi seperti nama, nomor telepon, alamat email, dan alamat pengiriman saat Anda membuat pesanan melalui platform kami.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">2. Penggunaan Informasi</h2>
                <p>Informasi yang kami kumpulkan hanya digunakan untuk keperluan pemrosesan pesanan, pengiriman, dan komunikasi terkait layanan katering kami.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">3. Keamanan Data</h2>
                <p>Kami menerapkan langkah-langkah keamanan untuk melindungi informasi Anda dari akses yang tidak sah. Kami tidak akan menjual atau menyebarkan informasi Anda kepada pihak ketiga.</p>
            </div>
        </div>
    </div>
</template>
