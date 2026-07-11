<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import DatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';

const page = usePage();
const user = computed(() => page.props.auth.user);

// Cart State
const cart = ref([]);

onMounted(() => {
    const saved = localStorage.getItem('cart');
    if (saved) {
        cart.value = JSON.parse(saved);
    }
});

watch(cart, (newVal) => {
    localStorage.setItem('cart', JSON.stringify(newVal));
}, { deep: true });

const removeFromCart = (itemId) => {
    cart.value = cart.value.filter(item => item.id !== itemId);
};

const updateQuantity = (itemId, change) => {
    const item = cart.value.find(item => item.id === itemId);
    if (!item) return;
    item.quantity += change;
    if (item.quantity <= 0) {
        removeFromCart(itemId);
    }
};

const cartTotal = computed(() => {
    return cart.value.reduce((total, item) => total + (item.price * item.quantity), 0);
});

const cartItemsCount = computed(() => {
    return cart.value.reduce((total, item) => total + item.quantity, 0);
});

// Checkout Modal State
const isCheckoutOpen = ref(false);

const tomorrowDate = computed(() => {
    const today = new Date();
    today.setDate(today.getDate() + 1);
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
});

const form = useForm({
    customer_name: user.value?.name || '',
    customer_phone: '',
    customer_address: '',
    delivery_date: '',
    notes: '',
    items: [],
});

// Date picker state
const selectedDate = ref(null);
watch(selectedDate, (val) => {
    if (val) {
        const d = new Date(val);
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        form.delivery_date = `${year}-${month}-${day}`;
    } else {
        form.delivery_date = '';
    }
});

const openCheckoutModal = () => {
    form.customer_name = user.value?.name || '';
    form.items = cart.value.map(item => ({
        id: item.id,
        quantity: item.quantity
    }));
    isCheckoutOpen.value = true;
};

const closeCheckoutModal = () => {
    isCheckoutOpen.value = false;
    form.reset();
};

const submitOrder = () => {
    form.post(route('customer.orders.store'), {
        onSuccess: () => {
            cart.value = [];
            localStorage.removeItem('cart');
            closeCheckoutModal();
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
</script>

<template>
    <Head title="Keranjang Belanja - Kateringku" />

    <CustomerLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-bold leading-tight text-primary">
                    Keranjang Belanja
                </h2>
                <p class="text-xs text-text-secondary mt-1">Selesaikan pesanan katering Anda di sini.</p>
            </div>
        </template>

        <div class="py-8 min-h-screen text-on-surface">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                
                <div class="bg-surface border border-border-subtle/50 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center justify-between border-b border-border-subtle/50 pb-4 mb-6">
                        <h3 class="font-bold text-xl text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-2xl">shopping_cart</span>
                            Daftar Pesanan
                        </h3>
                        <span class="bg-primary/10 text-primary text-sm font-bold px-3 py-1 rounded-full border border-primary/20">
                            {{ cartItemsCount }} item
                        </span>
                    </div>

                    <!-- Cart Items -->
                    <div v-if="cart.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
                        <span class="material-symbols-outlined text-5xl text-text-secondary/50 mb-4">production_quantity_limits</span>
                        <p class="text-text-secondary text-lg font-medium">Keranjang Anda masih kosong</p>
                        <p class="text-sm text-text-secondary/80 mt-2 mb-6">Pilih menu favorit Anda dan nikmati hidangan kami.</p>
                        <Link :href="route('customer.dashboard')" class="bg-primary hover:bg-white text-background px-6 py-2.5 rounded-xl font-bold transition-all duration-200 shadow-md inline-block">
                            Lihat Menu Katering
                        </Link>
                    </div>

                    <div v-else class="space-y-4">
                        <div
                            v-for="item in cart"
                            :key="item.id"
                            class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 bg-surface-variant/40 border border-border-subtle/20 rounded-xl relative group"
                        >
                            <!-- Small image or icon -->
                            <div class="w-20 h-20 rounded-lg bg-surface-variant shrink-0 overflow-hidden flex items-center justify-center">
                                <img v-if="item.image_url" :src="item.image_url" :alt="item.name" class="w-full h-full object-cover" />
                                <span v-else class="material-symbols-outlined text-text-secondary text-3xl">restaurant</span>
                            </div>

                            <!-- Details -->
                            <div class="flex-1 min-w-0">
                                <h4 class="text-base font-bold text-on-surface truncate pr-8">{{ item.name }}</h4>
                                <p class="text-sm text-primary font-semibold mt-1">{{ formatPrice(item.price) }}</p>
                            </div>

                            <!-- Controls -->
                            <div class="flex items-center gap-3 shrink-0">
                                <button
                                    @click="updateQuantity(item.id, -1)"
                                    class="w-8 h-8 rounded-lg bg-surface hover:bg-primary hover:text-background border border-border-subtle flex items-center justify-center transition-colors"
                                >
                                    <span class="material-symbols-outlined text-sm">remove</span>
                                </button>
                                <span class="text-sm font-bold text-on-surface px-2 w-6 text-center">{{ item.quantity }}</span>
                                <button
                                    @click="updateQuantity(item.id, 1)"
                                    class="w-8 h-8 rounded-lg bg-surface hover:bg-primary hover:text-background border border-border-subtle flex items-center justify-center transition-colors"
                                >
                                    <span class="material-symbols-outlined text-sm">add</span>
                                </button>
                                <div class="w-24 text-right">
                                    <p class="font-bold text-on-surface">{{ formatPrice(item.price * item.quantity) }}</p>
                                </div>
                            </div>

                            <!-- Delete button -->
                            <button
                                @click="removeFromCart(item.id)"
                                class="absolute top-2 right-2 sm:relative sm:top-auto sm:right-auto text-text-secondary hover:text-red-400 p-2 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity duration-200"
                                title="Hapus"
                            >
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </div>
                    </div>

                    <!-- Cart Summary & Action -->
                    <div v-if="cart.length > 0" class="mt-8 pt-6 border-t border-border-subtle/50 space-y-6">
                        <div class="flex items-center justify-between">
                            <span class="text-text-secondary font-medium text-lg">Total Pembayaran</span>
                            <span class="font-bold text-primary text-2xl">{{ formatPrice(cartTotal) }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-text-secondary bg-surface-variant/30 p-3 rounded-lg border border-border-subtle/10">
                            <span class="material-symbols-outlined text-yellow-500 shrink-0 text-base">info</span>
                            <span>Pemesanan katering saat ini hanya mendukung metode pembayaran Tunai (Cash / COD) saat pengiriman.</span>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <Link :href="route('customer.dashboard')" class="w-full sm:w-auto px-6 py-3 rounded-xl border border-border-subtle text-text-secondary hover:text-on-surface hover:bg-surface-variant transition-colors text-center font-bold">
                                Lanjut Belanja
                            </Link>
                            <button
                                @click="openCheckoutModal"
                                class="w-full sm:flex-1 bg-primary hover:bg-white text-background py-3 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2 shadow-[0_4px_14px_0_rgba(251,191,36,0.25)] text-lg"
                            >
                                <span class="material-symbols-outlined">check_circle</span>
                                Checkout Pesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= CHECKOUT MODAL ======= -->
        <Transition name="modal">
            <div v-if="isCheckoutOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
                <div class="bg-surface border border-border-subtle w-full max-w-2xl rounded-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">

                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-border-subtle/50 flex items-center justify-between shrink-0">
                        <h3 class="font-bold text-primary text-lg flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">shopping_bag</span>
                            Formulir Checkout Pesanan
                        </h3>
                        <button @click="closeCheckoutModal" class="text-text-secondary hover:text-on-surface transition-colors">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <!-- Modal Form Wrapper -->
                    <form @submit.prevent="submitOrder" class="flex flex-col flex-1 min-h-0">

                        <!-- Modal Body (Scrollable) -->
                        <div class="p-6 overflow-y-auto flex-1 space-y-5">

                            <!-- Order Summary Box -->
                            <div class="bg-surface-variant/40 border border-border-subtle/20 rounded-xl p-4 space-y-2">
                                <h4 class="text-sm font-bold text-on-surface uppercase tracking-wider">Ringkasan Pesanan</h4>
                                <div class="space-y-1.5 max-h-24 overflow-y-auto pr-1">
                                    <div v-for="item in cart" :key="item.id" class="flex justify-between text-sm text-text-secondary">
                                        <span class="truncate max-w-[200px]">{{ item.name }} x{{ item.quantity }}</span>
                                        <span class="font-medium text-on-surface">{{ formatPrice(item.price * item.quantity) }}</span>
                                    </div>
                                </div>
                                <div class="border-t border-border-subtle/30 pt-2 mt-2 flex justify-between text-base">
                                    <span class="font-bold text-on-surface">Total Harga</span>
                                    <span class="font-bold text-primary">{{ formatPrice(cartTotal) }}</span>
                                </div>
                            </div>

                            <!-- Nama Penerima -->
                            <div>
                                <label class="block text-sm font-bold text-text-secondary mb-1.5">Nama Penerima <span class="text-red-400">*</span></label>
                                <input
                                    v-model="form.customer_name"
                                    type="text"
                                    required
                                    placeholder="Masukkan nama lengkap penerima"
                                    class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface text-on-surface shadow-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                />
                                <p v-if="form.errors.customer_name" class="text-red-400 text-xs mt-1">{{ form.errors.customer_name }}</p>
                            </div>

                            <!-- No HP -->
                            <div>
                                <label class="block text-sm font-bold text-text-secondary mb-1.5">No. WhatsApp / HP <span class="text-red-400">*</span></label>
                                <input
                                    v-model="form.customer_phone"
                                    type="text"
                                    required
                                    placeholder="Contoh: 08123456789"
                                    class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface text-on-surface shadow-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                />
                                <p v-if="form.errors.customer_phone" class="text-red-400 text-xs mt-1">{{ form.errors.customer_phone }}</p>
                            </div>

                            <!-- Tanggal Pengiriman -->
                            <div>
                                <label class="block text-sm font-bold text-text-secondary mb-1.5">Tanggal Pengiriman <span class="text-red-400">*</span></label>
                                <DatePicker
                                    v-model:value="selectedDate"
                                    type="date"
                                    :disabled-date="(d) => d < new Date(tomorrowDate)"
                                    format="DD MMMM YYYY"
                                    value-type="date"
                                    placeholder="Pilih tanggal pengiriman"
                                    input-class="mx-input-custom"
                                    class="w-full"
                                />
                                <p class="text-xs text-text-secondary mt-1">Pemesanan minimal dilakukan H-1 (besok).</p>
                                <p v-if="form.errors.delivery_date" class="text-red-400 text-xs mt-1">{{ form.errors.delivery_date }}</p>
                            </div>

                            <!-- Alamat Pengiriman -->
                            <div>
                                <label class="block text-sm font-bold text-text-secondary mb-1.5">Alamat Lengkap <span class="text-red-400">*</span></label>
                                <textarea
                                    v-model="form.customer_address"
                                    required
                                    rows="3"
                                    placeholder="Tuliskan alamat lengkap pengiriman katering"
                                    class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface text-on-surface shadow-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-none transition-colors"
                                ></textarea>
                                <p v-if="form.errors.customer_address" class="text-red-400 text-xs mt-1">{{ form.errors.customer_address }}</p>
                            </div>

                            <!-- Catatan Tambahan -->
                            <div>
                                <label class="block text-sm font-bold text-text-secondary mb-1.5">Catatan Tambahan <span class="text-text-secondary/50 font-normal">(Opsional)</span></label>
                                <textarea
                                    v-model="form.notes"
                                    rows="2"
                                    placeholder="Contoh: Sambal dipisah, minta sendok plastik..."
                                    class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface text-on-surface shadow-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-none transition-colors"
                                ></textarea>
                                <p v-if="form.errors.notes" class="text-red-400 text-xs mt-1">{{ form.errors.notes }}</p>
                            </div>

                            <!-- Info Pembayaran -->
                            <div class="p-4 bg-primary/5 border border-primary/20 rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-primary text-2xl">payments</span>
                                    <div>
                                        <p class="text-sm font-bold text-on-surface">Metode Pembayaran</p>
                                        <p class="text-xs text-text-secondary">Tunai / Cash on Delivery (COD)</p>
                                    </div>
                                </div>
                                <span class="bg-primary/20 text-primary text-xs font-bold px-3 py-1 rounded-md border border-primary/30 uppercase tracking-wide">
                                    Cash
                                </span>
                            </div>

                        </div>

                        <!-- Modal Footer -->
                        <div class="px-6 py-4 border-t border-border-subtle/50 bg-surface flex justify-end gap-3 shrink-0">
                            <button
                                type="button"
                                @click="closeCheckoutModal"
                                class="px-5 py-2.5 rounded-xl text-sm font-bold border border-border-subtle text-text-secondary hover:text-on-surface hover:bg-surface-variant transition-colors"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200 flex items-center gap-2 shadow-md disabled:opacity-50"
                            >
                                <span v-if="form.processing" class="material-symbols-outlined animate-spin text-lg">autorenew</span>
                                <span v-else class="material-symbols-outlined text-lg">local_shipping</span>
                                Konfirmasi &amp; Kirim Pesanan
                            </button>
                        </div>

                    </form>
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

/* ===== DatePicker Theme (Dark Mode) ===== */
:global(.mx-datepicker) {
    width: 100%;
}
:global(.mx-input-wrapper .mx-input-custom) {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    border: 1px solid rgba(255, 225, 167, 0.2);
    background-color: var(--color-surface, #1c2e2b);
    color: var(--color-on-surface, #e8f5e4);
    font-size: 0.875rem;
    box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}
:global(.mx-input-wrapper .mx-input-custom:focus) {
    border-color: rgba(255, 225, 167, 0.7);
    box-shadow: 0 0 0 3px rgba(255, 225, 167, 0.1);
}
:global(.mx-input-wrapper .mx-icon-calendar),
:global(.mx-input-wrapper .mx-icon-clear) {
    color: rgba(255, 225, 167, 0.6);
}

/* Calendar popup */
:global(.mx-datepicker-popup) {
    background-color: #1a2e2b !important;
    border: 1px solid rgba(255, 225, 167, 0.2) !important;
    border-radius: 0.75rem !important;
    box-shadow: 0 20px 40px rgba(0,0,0,0.4) !important;
    overflow: hidden;
}
:global(.mx-calendar-header) {
    padding: 10px 12px;
    background-color: transparent;
}
:global(.mx-btn) {
    color: rgba(255, 225, 167, 0.85) !important;
    font-weight: 600;
}
:global(.mx-btn:hover) {
    color: #ffe1a7 !important;
    background-color: rgba(255, 225, 167, 0.1) !important;
}
:global(.mx-calendar-content .cell) {
    color: rgba(255, 225, 167, 0.75) !important;
    border-radius: 0.5rem;
}
:global(.mx-calendar-content .cell:hover) {
    background-color: rgba(255, 225, 167, 0.12) !important;
    color: #ffe1a7 !important;
}
:global(.mx-calendar-content .cell.active) {
    background-color: rgba(255, 225, 167, 0.9) !important;
    color: #1a2e2b !important;
    font-weight: 700;
    border-radius: 0.5rem;
}
:global(.mx-calendar-content .cell.today) {
    color: #ffe1a7 !important;
    border: 1px solid rgba(255, 225, 167, 0.4) !important;
}
:global(.mx-calendar-content .cell.disabled) {
    color: rgba(255, 225, 167, 0.2) !important;
    cursor: not-allowed;
}
:global(.mx-table-date .today) {
    color: #ffe1a7 !important;
}
:global(.mx-calendar-content .cell.not-current-month) {
    color: rgba(255, 225, 167, 0.25) !important;
}
:global(.mx-datepicker-footer) {
    background: #1a2e2b !important;
    border-top: 1px solid rgba(255, 225, 167, 0.15) !important;
}
:global(.mx-datepicker-footer .mx-btn) {
    color: rgba(255, 225, 167, 0.7) !important;
}

/* Weekday header row */
:global(.mx-table th) {
    color: rgba(255, 225, 167, 0.45) !important;
    font-weight: 600;
    font-size: 0.7rem;
}

/* ===== DatePicker Theme (Light Mode) ===== */
:global(html.light .mx-input-wrapper .mx-input-custom) {
    background-color: #faf9f8 !important;
    border-color: rgba(121, 89, 0, 0.25) !important;
    color: #1a1c1c !important;
}
:global(html.light .mx-input-wrapper .mx-input-custom:focus) {
    border-color: #795900 !important;
    box-shadow: 0 0 0 3px rgba(121, 89, 0, 0.1) !important;
}
:global(html.light .mx-input-wrapper .mx-icon-calendar),
:global(html.light .mx-input-wrapper .mx-icon-clear) {
    color: rgba(121, 89, 0, 0.6) !important;
}
:global(html.light .mx-datepicker-popup) {
    background-color: #faf9f8 !important;
    border: 1px solid rgba(121, 89, 0, 0.2) !important;
    box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
}
:global(html.light .mx-btn) {
    color: #795900 !important;
}
:global(html.light .mx-btn:hover) {
    color: #5a4200 !important;
    background-color: rgba(121, 89, 0, 0.08) !important;
}
:global(html.light .mx-calendar-content .cell) {
    color: #4f4633 !important;
}
:global(html.light .mx-calendar-content .cell:hover) {
    background-color: rgba(121, 89, 0, 0.1) !important;
    color: #795900 !important;
}
:global(html.light .mx-calendar-content .cell.active) {
    background-color: #795900 !important;
    color: #fff !important;
}
:global(html.light .mx-calendar-content .cell.today) {
    color: #795900 !important;
    border: 1px solid rgba(121, 89, 0, 0.4) !important;
}
:global(html.light .mx-calendar-content .cell.disabled) {
    color: rgba(121, 89, 0, 0.2) !important;
}
:global(html.light .mx-calendar-content .cell.not-current-month) {
    color: rgba(79, 70, 51, 0.3) !important;
}
:global(html.light .mx-table th) {
    color: rgba(121, 89, 0, 0.5) !important;
}
:global(html.light .mx-datepicker-footer) {
    background: #f0ede8 !important;
    border-top: 1px solid rgba(121, 89, 0, 0.15) !important;
}
</style>
