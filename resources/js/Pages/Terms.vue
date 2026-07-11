<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Syarat dan Ketentuan" />
    <div class="min-h-screen bg-background text-on-background font-body-md py-12 px-6">
        <div class="max-w-3xl mx-auto bg-surface border border-border-subtle rounded-xl p-8 shadow-sm">
            <div class="mb-8">
                <Link :href="route('home')" class="text-primary hover:opacity-80 flex items-center gap-2 text-sm font-bold">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Kembali ke Beranda
                </Link>
            </div>
            
            <h1 class="text-3xl font-h3 text-primary mb-6">Syarat dan Ketentuan</h1>
            <div class="space-y-4 text-text-secondary">
                <p>Terakhir diperbarui: Juli 2026</p>
                <p>Selamat datang di Kateringku. Dengan mengakses dan menggunakan layanan kami, Anda menyetujui syarat dan ketentuan berikut:</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">1. Pemesanan</h2>
                <p>Pemesanan harus dilakukan maksimal H-3 sebelum acara untuk memastikan ketersediaan bahan dan persiapan yang optimal.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">2. Pembayaran</h2>
                <p>Pembayaran penuh (100%) wajib dilakukan sebelum pesanan diproses. Jika terdapat pembatalan sepihak, pembayaran tidak dapat dikembalikan secara penuh sesuai dengan kebijakan kami.</p>
                
                <h2 class="text-xl font-bold text-on-surface mt-6 mb-2">3. Pengiriman</h2>
                <p>Pengiriman akan dilakukan pada waktu yang telah disepakati. Kami tidak bertanggung jawab atas keterlambatan yang disebabkan oleh force majeure atau kendala di luar kendali kami.</p>
            </div>
        </div>
    </div>
</template>
