<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Bar } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

const props = defineProps({
    totalOrders: Number,
    totalRevenue: Number,
    favoriteMenus: Array,
    testimonials: Array,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
    }).format(date);
};

// Chart Data
const chartData = computed(() => {
    return {
        labels: props.favoriteMenus.map(menu => menu.name),
        datasets: [
            {
                label: 'Total Terjual',
                backgroundColor: '#059669', // Emerald for Admin
                borderRadius: 4,
                data: props.favoriteMenus.map(menu => menu.total_sold),
            }
        ]
    };
});

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false,
        },
        tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { size: 14, family: 'Outfit' },
            bodyFont: { size: 13, family: 'Outfit' },
            padding: 12,
            cornerRadius: 8,
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                color: 'rgba(200, 200, 200, 0.1)',
            },
            ticks: {
                stepSize: 1,
            }
        },
        x: {
            grid: {
                display: false,
            }
        }
    }
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold leading-tight text-primary">
                Dashboard Admin
            </h2>
        </template>

        <div class="py-6 sm:py-8 h-full">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
                
                <!-- Welcome & Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-surface rounded-2xl p-6 border border-border-subtle shadow-sm flex flex-col justify-center">
                        <h3 class="text-lg font-semibold text-text-secondary">Ringkasan Sistem</h3>
                        <p class="text-2xl font-bold text-on-surface mt-1">Kateringku</p>
                    </div>

                    <div class="bg-emerald-500/10 rounded-2xl p-6 border border-emerald-500/20 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">Total Semua Pesanan</p>
                            <p class="text-3xl font-bold text-on-surface mt-2">{{ totalOrders }}</p>
                        </div>
                        <div class="w-14 h-14 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <span class="material-symbols-outlined text-3xl">shopping_cart_checkout</span>
                        </div>
                    </div>

                    <div class="bg-blue-500/10 rounded-2xl p-6 border border-blue-500/20 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-blue-600 dark:text-blue-400">Total Pendapatan</p>
                            <p class="text-2xl font-bold text-on-surface mt-2">{{ formatPrice(totalRevenue) }}</p>
                        </div>
                        <div class="w-14 h-14 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400">
                            <span class="material-symbols-outlined text-3xl">payments</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Chart Section -->
                    <div class="lg:col-span-2 bg-surface rounded-2xl p-6 border border-border-subtle shadow-sm">
                        <h3 class="text-lg font-bold text-on-surface mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">bar_chart</span>
                            Menu Terfavorit
                        </h3>
                        <div class="relative h-72 w-full">
                            <Bar v-if="favoriteMenus.length > 0" :data="chartData" :options="chartOptions" />
                            <div v-else class="w-full h-full flex items-center justify-center text-text-secondary">
                                Belum ada data pesanan.
                            </div>
                        </div>
                    </div>

                    <!-- Testimonials -->
                    <div class="bg-surface rounded-2xl p-6 border border-border-subtle shadow-sm flex flex-col">
                        <h3 class="text-lg font-bold text-on-surface mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">forum</span>
                            Testimoni Terbaru
                        </h3>
                        
                        <div v-if="testimonials.length > 0" class="flex-1 overflow-y-auto pr-2">
                            <div v-for="(testi, index) in testimonials" :key="testi.id" 
                                class="py-4"
                                :class="index !== testimonials.length - 1 ? 'border-b border-border-subtle/50' : ''"
                            >
                                <div class="flex justify-between items-start">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-on-primary text-sm font-bold shrink-0 shadow-sm">
                                            {{ testi.avatar_text || testi.name.substring(0,2).toUpperCase() }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-on-surface leading-tight">{{ testi.name }}</p>
                                            <p class="text-[10px] text-text-secondary">{{ formatDate(testi.created_at) }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center text-primary">
                                        <span class="material-symbols-outlined text-sm font-fill" style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="text-xs font-bold ml-0.5">{{ testi.rating }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-text-secondary mt-3 line-clamp-3">"{{ testi.review }}"</p>
                            </div>
                        </div>
                        <div v-else class="flex-1 flex items-center justify-center text-text-secondary">
                            Belum ada testimoni.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
