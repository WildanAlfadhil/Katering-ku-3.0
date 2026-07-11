<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const openDropdownId = ref(null);

const toggleDropdown = (orderId) => {
    openDropdownId.value = openDropdownId.value === orderId ? null : orderId;
};

const selectStatus = (orderId, status) => {
    openDropdownId.value = null;
    updateStatus(orderId, status);
};

const statusOptions = [
    { value: 'pending', label: 'Pending' },
    { value: 'processing', label: 'Processing' },
    { value: 'completed', label: 'Completed' },
    { value: 'cancelled', label: 'Cancelled' },
];

const handleClickOutside = (e) => {
    if (!e.target.closest('.status-dropdown-wrapper')) {
        openDropdownId.value = null;
    }
};

onMounted(() => document.addEventListener('click', handleClickOutside));
onUnmounted(() => document.removeEventListener('click', handleClickOutside));

const props = defineProps({
    orders: Array,
    favoriteMenus: Array
});

const isUpdating = ref(null);

const updateStatus = (orderId, newStatus) => {
    isUpdating.value = orderId;
    
    router.patch(route('admin.orders.update', orderId), {
        status: newStatus
    }, {
        preserveScroll: true,
        onFinish: () => {
            isUpdating.value = null;
        }
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium'
    }).format(date);
};

const formatDateTime = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'short',
        timeStyle: 'short'
    }).format(date);
};

const getStatusClass = (status) => {
    switch (status) {
        case 'pending':
            return 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20';
        case 'processing':
            return 'bg-blue-500/10 text-blue-400 border-blue-500/20';
        case 'completed':
            return 'bg-green-500/10 text-green-400 border-green-500/20';
        case 'cancelled':
            return 'bg-red-500/10 text-red-400 border-red-500/20';
        default:
            return 'bg-gray-500/10 text-gray-400 border-gray-500/20';
    }
};
</script>

<template>
    <Head title="Manajemen Pesanan - Kateringku Admin" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary">
                    Daftar Pesanan Katering
                </h2>
        </template>

        <div class="py-6 sm:py-12 min-h-screen text-on-surface">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- If no orders -->
                <div v-if="orders.length === 0" class="overflow-hidden bg-surface border border-border-subtle rounded-xl shadow-xl p-xl text-center">
                    <span class="material-symbols-outlined text-text-secondary text-5xl mb-sm">list_alt</span>
                    <p class="text-text-secondary text-lg">Belum ada pesanan masuk.</p>
                </div>

                <!-- Orders List -->
                <div v-else class="flex flex-col gap-lg">
                    <div
                        v-for="order in orders"
                        :key="order.id"
                        class="bg-surface border border-border-subtle rounded-xl shadow-xl hover:border-primary/30 transition-all"
                    >
                        <!-- Card Header: Order ID + Status Badge -->
                        <div class="flex items-center justify-between px-4 py-3 border-b border-border-subtle/50 bg-surface-variant/20 rounded-t-xl">
                            <span class="text-text-accent font-bold text-base">Order #{{ order.id }}</span>
                            <span
                                class="px-3 py-0.5 rounded-full border text-xs font-bold uppercase tracking-wider"
                                :class="getStatusClass(order.status)"
                            >
                                {{ order.status }}
                            </span>
                        </div>

                        <div class="p-4 flex flex-col gap-4">
                            <!-- Row 1: Client Info + Delivery Dates (side by side on sm+) -->
                            <div class="flex flex-col sm:flex-row gap-4">
                                <!-- Client Info -->
                                <div class="flex-1 flex flex-col gap-1 text-sm">
                                    <p class="font-bold text-on-surface">{{ order.customer_name }}</p>
                                    <p><span class="text-text-secondary">HP: </span><a :href="'https://wa.me/' + order.customer_phone" target="_blank" class="text-primary hover:underline">{{ order.customer_phone }}</a></p>
                                    <p class="whitespace-pre-line"><span class="text-text-secondary">Alamat: </span>{{ order.customer_address }}</p>
                                </div>

                                <!-- Delivery Dates -->
                                <div class="shrink-0 text-sm space-y-1 sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0">
                                    <p><span class="text-text-secondary text-xs block">Tanggal Pesan</span>{{ formatDateTime(order.created_at) }}</p>
                                    <p><span class="text-text-secondary text-xs block">Tanggal Pengiriman</span><strong class="text-primary">{{ formatDate(order.delivery_date) }}</strong></p>
                                </div>
                            </div>

                            <!-- Row 2: Order Items -->
                            <div class="border-t border-border-subtle/40 pt-3">
                                <h4 class="font-bold text-xs text-text-accent mb-2 flex items-center gap-1 uppercase tracking-wider">
                                    <span class="material-symbols-outlined text-sm">restaurant_menu</span>
                                    Menu Yang Dipesan
                                </h4>
                                <ul class="divide-y divide-border-subtle/30">
                                    <li
                                        v-for="item in order.order_items"
                                        :key="item.id"
                                        class="py-1.5 flex justify-between text-sm"
                                    >
                                        <span class="text-text-primary">{{ item.menu_item ? item.menu_item.name : 'Menu Terhapus' }} <strong class="text-primary">x{{ item.quantity }}</strong></span>
                                        <span class="text-text-secondary shrink-0 ml-2">{{ formatPrice(item.price * item.quantity) }}</span>
                                    </li>
                                </ul>
                                <div v-if="order.notes" class="mt-2 bg-background/50 border border-border-subtle/50 rounded-lg p-2 text-xs italic text-text-secondary">
                                    <strong class="text-on-surface not-italic block mb-0.5">Catatan:</strong>
                                    "{{ order.notes }}"
                                </div>
                            </div>

                            <!-- Row 3: Total + Status Changer -->
                            <div class="border-t border-border-subtle/40 pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <span class="text-text-secondary text-xs">Total Pembayaran</span>
                                    <p class="text-xl font-bold text-primary">{{ formatPrice(order.total_price) }}</p>
                                </div>

                                <!-- Status Changer -->
                                <div class="flex items-center gap-2">
                                    <label class="text-xs text-text-secondary whitespace-nowrap">Ubah Status:</label>
                                    <div class="relative flex-1 sm:flex-none status-dropdown-wrapper">
                                        <button
                                            type="button"
                                            @click="toggleDropdown(order.id)"
                                            :disabled="isUpdating === order.id"
                                            class="flex items-center justify-between gap-2 bg-surface border border-border-subtle rounded-lg px-3 py-1.5 text-xs text-on-surface focus:outline-none focus:border-primary transition-colors cursor-pointer w-full sm:w-36 hover:bg-surface-variant disabled:opacity-50"
                                        >
                                            <span>{{ statusOptions.find(s => s.value === order.status)?.label || order.status }}</span>
                                            <span class="material-symbols-outlined text-sm text-text-secondary transition-transform duration-200" :class="openDropdownId === order.id ? 'rotate-180' : ''">expand_more</span>
                                        </button>

                                        <Transition
                                            enter-active-class="transition ease-out duration-150"
                                            enter-from-class="opacity-0 translate-y-1"
                                            enter-to-class="opacity-100 translate-y-0"
                                            leave-active-class="transition ease-in duration-100"
                                            leave-from-class="opacity-100 translate-y-0"
                                            leave-to-class="opacity-0 translate-y-1"
                                        >
                                            <div
                                                v-if="openDropdownId === order.id"
                                                class="absolute right-0 top-full mt-1 z-50 w-full sm:w-36 bg-surface border border-border-subtle rounded-xl shadow-2xl overflow-hidden py-1"
                                            >
                                                <button
                                                    v-for="opt in statusOptions"
                                                    :key="opt.value"
                                                    type="button"
                                                    @click="selectStatus(order.id, opt.value)"
                                                    class="w-full text-left px-4 py-2 text-xs font-medium transition-colors hover:bg-primary/10 hover:text-primary"
                                                    :class="order.status === opt.value ? 'text-primary font-bold bg-primary/5' : 'text-on-surface'"
                                                >
                                                    {{ opt.label }}
                                                </button>
                                            </div>
                                        </Transition>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Close dropdown when clicking outside */
</style>
