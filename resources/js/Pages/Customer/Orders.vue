<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

const props = defineProps({
    orders: Array,
});

const isDetailOpen = ref(false);
const selectedOrder = ref(null);

const openDetailModal = (order) => {
    selectedOrder.value = order;
    isDetailOpen.value = true;
};

const closeDetailModal = () => {
    isDetailOpen.value = false;
    selectedOrder.value = null;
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
    if (!dateString) return '';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'long'
    }).format(date);
};

const getStatusClass = (status) => {
    switch (status) {
        case 'pending':
            return 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20';
        case 'processing':
            return 'bg-blue-500/10 text-blue-400 border border-blue-500/20';
        case 'completed':
            return 'bg-green-500/10 text-green-400 border border-green-500/20';
        case 'cancelled':
            return 'bg-red-500/10 text-red-400 border border-red-500/20';
        default:
            return 'bg-neutral-500/10 text-neutral-400 border border-neutral-500/20';
    }
};

const getStatusText = (status) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Konfirmasi';
        case 'processing':
            return 'Sedang Diproses';
        case 'completed':
            return 'Selesai';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return status;
    }
};
</script>

<template>
    <Head title="Pesanan Saya - Kateringku" />

    <CustomerLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-bold leading-tight text-primary">
                    Riwayat Pesanan Saya
                </h2>
                <p class="text-xs text-text-secondary mt-1">Pantau status pengiriman dan riwayat pemesanan katering Anda.</p>
            </div>
        </template>

        <div class="py-8 min-h-screen text-on-surface">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                
                <!-- Success Message -->
                <div v-if="$page.props.flash?.success" class="mb-6 bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl font-medium text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    {{ $page.props.flash.success }}
                </div>

                <!-- Empty State -->
                <div v-if="orders.length === 0" class="flex flex-col items-center justify-center py-20 bg-surface border border-border-subtle/40 rounded-2xl">
                    <span class="material-symbols-outlined text-5xl text-text-secondary mb-4">receipt_long</span>
                    <p class="text-text-secondary font-semibold text-lg">Belum ada pesanan</p>
                    <p class="text-xs text-text-secondary/80 mt-1 mb-6">Anda belum pernah memesan katering di sini.</p>
                    <Link
                        :href="route('customer.dashboard')"
                        class="bg-primary hover:bg-white text-background px-5 py-2.5 rounded-xl font-bold text-sm transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg"
                    >
                        <span class="material-symbols-outlined text-sm">restaurant_menu</span>
                        Mulai Pesan Menu
                    </Link>
                </div>

                <!-- Orders Table / Card List -->
                <div v-else class="bg-surface border border-border-subtle/50 rounded-2xl overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-border-subtle/50 bg-surface-variant/30 text-text-secondary font-bold text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4">ID Pesanan</th>
                                    <th class="px-6 py-4">Penerima</th>
                                    <th class="px-6 py-4">Tanggal Kirim</th>
                                    <th class="px-6 py-4">Total Harga</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-subtle/30">
                                <tr
                                    v-for="order in orders"
                                    :key="order.id"
                                    class="hover:bg-surface-variant/20 transition-colors"
                                >
                                    <!-- ID -->
                                    <td class="px-6 py-4 font-bold text-on-surface">
                                        #{{ order.id }}
                                    </td>
                                    <!-- Customer Name -->
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-on-surface">{{ order.customer_name }}</div>
                                        <div class="text-xs text-text-secondary mt-0.5">{{ order.customer_phone }}</div>
                                    </td>
                                    <!-- Delivery Date -->
                                    <td class="px-6 py-4 text-on-surface">
                                        {{ formatDate(order.delivery_date) }}
                                    </td>
                                    <!-- Total Price -->
                                    <td class="px-6 py-4 font-bold text-primary">
                                        {{ formatPrice(order.total_price) }}
                                    </td>
                                    <!-- Status Badge -->
                                    <td class="px-6 py-4">
                                        <span :class="['px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider', getStatusClass(order.status)]">
                                            {{ getStatusText(order.status) }}
                                        </span>
                                    </td>
                                    <!-- Action -->
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            @click="openDetailModal(order)"
                                            class="bg-surface-variant hover:bg-primary hover:text-background border border-border-subtle hover:border-primary/20 text-on-surface px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-200 flex items-center gap-1 ml-auto"
                                        >
                                            <span class="material-symbols-outlined text-sm">visibility</span>
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- ======= ORDER DETAIL MODAL ======= -->
        <Transition name="modal">
            <div v-if="isDetailOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
                <div class="bg-surface border border-border-subtle w-full max-w-2xl rounded-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
                    
                    <!-- Modal Header -->
                    <div class="px-6 py-5 border-b border-border-subtle/50 flex items-center justify-between shrink-0">
                        <h3 class="font-bold text-primary text-xl flex items-center gap-2">
                            <span class="material-symbols-outlined text-2xl">receipt_long</span>
                            Detail Pesanan #{{ selectedOrder?.id }}
                        </h3>
                        <button @click="closeDetailModal" class="text-text-secondary hover:text-on-surface transition-colors">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <!-- Modal Body (Scrollable) -->
                    <div class="p-6 overflow-y-auto space-y-6 flex-1">
                        
                        <!-- Status and Summary info -->
                        <div class="flex items-center justify-between p-4 bg-surface-variant/40 border border-border-subtle/20 rounded-xl">
                            <div>
                                <p class="text-xs text-text-secondary font-bold uppercase tracking-wide">Status Pesanan</p>
                                <span :class="['inline-block mt-1.5 px-3 py-1 rounded-full text-sm font-bold uppercase tracking-wider', getStatusClass(selectedOrder?.status)]">
                                    {{ getStatusText(selectedOrder?.status) }}
                                </span>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-text-secondary font-bold uppercase tracking-wide">Metode Bayar</p>
                                <p class="text-sm font-bold text-primary uppercase mt-1.5">Tunai / COD</p>
                            </div>
                        </div>

                        <!-- Recipient Delivery Info -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-primary uppercase tracking-wider border-b border-border-subtle/30 pb-2">Informasi Pengiriman</h4>
                            <div class="grid grid-cols-3 gap-y-3 gap-x-2 text-sm">
                                <span class="text-text-secondary font-medium">Penerima</span>
                                <span class="col-span-2 text-on-surface font-semibold">: {{ selectedOrder?.customer_name }}</span>
                                
                                <span class="text-text-secondary font-medium">No. Telepon</span>
                                <span class="col-span-2 text-on-surface font-semibold">: {{ selectedOrder?.customer_phone }}</span>
                                
                                <span class="text-text-secondary font-medium">Tanggal Kirim</span>
                                <span class="col-span-2 text-on-surface font-semibold">: {{ formatDate(selectedOrder?.delivery_date) }}</span>
                                
                                <span class="text-text-secondary font-medium">Alamat</span>
                                <span class="col-span-2 text-on-surface">: {{ selectedOrder?.customer_address }}</span>
                                
                                <span class="text-text-secondary font-medium">Catatan</span>
                                <span class="col-span-2 text-on-surface italic">: {{ selectedOrder?.notes || '-' }}</span>
                            </div>
                        </div>

                        <!-- Ordered Items -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-primary uppercase tracking-wider border-b border-border-subtle/30 pb-2">Daftar Menu</h4>
                            <div class="space-y-3">
                                <div
                                    v-for="item in selectedOrder?.order_items"
                                    :key="item.id"
                                    class="flex items-center justify-between text-sm py-1"
                                >
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg bg-surface-variant flex items-center justify-center shrink-0 overflow-hidden">
                                            <img v-if="item.menu_item?.image_url" :src="item.menu_item?.image_url" class="w-full h-full object-cover" />
                                            <span v-else class="material-symbols-outlined text-text-secondary text-xl">restaurant</span>
                                        </div>
                                        <div>
                                            <p class="font-bold text-on-surface text-base">{{ item.menu_item?.name || 'Menu Terhapus' }}</p>
                                            <p class="text-text-secondary mt-0.5">{{ formatPrice(item.price) }} x{{ item.quantity }}</p>
                                        </div>
                                    </div>
                                    <span class="font-bold text-on-surface text-base">{{ formatPrice(item.price * item.quantity) }}</span>
                                </div>
                            </div>
                            
                            <!-- Total Price -->
                            <div class="border-t border-border-subtle/50 pt-4 mt-4 flex justify-between items-center">
                                <span class="text-on-surface font-bold text-base">Total Pembayaran</span>
                                <span class="text-primary font-bold text-xl">{{ formatPrice(selectedOrder?.total_price) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-4 border-t border-border-subtle/50 bg-surface flex justify-end shrink-0">
                        <button
                            @click="closeDetailModal"
                            class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200 shadow-md"
                        >
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </Transition>
    </CustomerLayout>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.25s ease;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}
.overflow-y-auto::-webkit-scrollbar-track {
    background: transparent;
}
.overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: rgba(255, 225, 167, 0.25);
    border-radius: 9999px;
}
.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background-color: rgba(255, 225, 167, 0.5);
}

:global(html.light) .overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: rgba(121, 89, 0, 0.2);
}
:global(html.light) .overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background-color: rgba(121, 89, 0, 0.4);
}
</style>
