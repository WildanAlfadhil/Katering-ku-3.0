<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

const props = defineProps({
    menuItems: Array,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

// Categories
const categories = computed(() => {
    const cats = props.menuItems.map(item => item.category || 'Lainnya');
    return ['Semua', ...new Set(cats)];
});
const activeCategory = ref('Semua');

// Search & Filter
const searchQuery = ref('');
const filteredMenuItems = computed(() => {
    let items = props.menuItems;
    
    // Filter by category
    if (activeCategory.value !== 'Semua') {
        items = items.filter(item => (item.category || 'Lainnya') === activeCategory.value);
    }

    // Filter by search
    if (searchQuery.value.trim()) {
        const query = searchQuery.value.toLowerCase();
        items = items.filter(item => 
            item.name.toLowerCase().includes(query) ||
            item.description.toLowerCase().includes(query)
        );
    }
    
    return items;
});

// Cart State
const cart = ref([]);
const showToast = ref(false);
const toastMessage = ref('');

onMounted(() => {
    const saved = localStorage.getItem('cart');
    if (saved) {
        cart.value = JSON.parse(saved);
    }
});

watch(cart, (newVal) => {
    localStorage.setItem('cart', JSON.stringify(newVal));
}, { deep: true });

const addToCart = (item) => {
    const existing = cart.value.find(cartItem => cartItem.id === item.id);
    if (existing) {
        existing.quantity++;
    } else {
        cart.value.push({
            id: item.id,
            name: item.name,
            price: item.price,
            image_url: item.image_url,
            quantity: 1
        });
    }
    
    // Show toast
    toastMessage.value = `${item.name} ditambahkan ke keranjang!`;
    showToast.value = true;
    setTimeout(() => {
        showToast.value = false;
    }, 3000);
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
    <Head title="Menu Katering - Kateringku" />

    <CustomerLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold leading-tight text-primary">
                        Pesan Menu Katering
                    </h2>
                    <p class="text-xs text-text-secondary mt-1">Pilih menu favorit Anda dan nikmati hidangan lezat kami.</p>
                </div>
                
                <!-- Search Input -->
                <div class="relative w-full sm:w-72">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-text-secondary">
                        <span class="material-symbols-outlined text-lg">search</span>
                    </span>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari menu makanan..."
                        class="w-full pl-10 pr-4 py-2 bg-surface-variant border border-border-subtle/50 rounded-lg text-sm text-on-surface placeholder-text-secondary focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-200"
                    />
                </div>
            </div>
        </template>

        <div class="py-8 min-h-screen text-on-surface relative">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                
                <!-- Categories Tabs -->
                <div class="mb-8 flex flex-nowrap overflow-x-auto gap-3 pb-2 scrollbar-hide" style="scrollbar-width: none;">
                    <button
                        v-for="category in categories"
                        :key="category"
                        @click="activeCategory = category"
                        class="px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-200 whitespace-nowrap border"
                        :class="activeCategory === category ? 'bg-primary text-background border-primary shadow-sm' : 'bg-surface text-text-secondary border-border-subtle hover:border-primary/50 hover:text-primary'"
                    >
                        {{ category }}
                    </button>
                </div>

                <!-- Menu List (Full Width) -->
                <div class="w-full space-y-6">
                    <div v-if="filteredMenuItems.length === 0" class="flex flex-col items-center justify-center py-16 bg-surface border border-border-subtle/40 rounded-2xl">
                        <span class="material-symbols-outlined text-4xl text-text-secondary mb-3">sentiment_dissatisfied</span>
                        <p class="text-text-secondary font-medium">Menu tidak ditemukan</p>
                        <p class="text-xs text-text-secondary/80 mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                    </div>
                    
                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <div
                            v-for="menu in filteredMenuItems"
                            :key="menu.id"
                            class="flex flex-col bg-surface border border-border-subtle/40 rounded-2xl overflow-hidden hover:shadow-md transition-shadow duration-300 group"
                        >
                            <!-- Menu Image & Rating -->
                            <div class="relative h-48 w-full bg-surface-variant overflow-hidden">
                                <img
                                    v-if="menu.image_url"
                                    :src="menu.image_url"
                                    :alt="menu.name"
                                    class="w-full h-full object-cover"
                                />
                                <div v-else class="w-full h-full flex flex-col items-center justify-center text-text-secondary/50">
                                    <span class="material-symbols-outlined text-4xl">restaurant</span>
                                    <span class="text-xs mt-1">Kateringku</span>
                                </div>
                                
                                <!-- Rating Badge -->
                                <div class="absolute top-3 right-3 bg-background/80 backdrop-blur-md px-2.5 py-1 rounded-full flex items-center gap-1 border border-border-subtle/50 shadow-md">
                                    <span class="material-symbols-outlined text-yellow-500 text-xs" style="font-variation-settings: 'FILL' 1;">star</span>
                                    <span class="text-xs font-bold text-on-surface">{{ Number(menu.rating).toFixed(1) }}</span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="font-bold text-on-surface group-hover:text-primary transition-colors text-base line-clamp-1">
                                    {{ menu.name }}
                                </h3>
                                <p class="text-text-secondary text-xs mt-1.5 line-clamp-2 flex-1">
                                    {{ menu.description || 'Tidak ada deskripsi untuk menu ini.' }}
                                </p>
                                
                                <!-- Price and Button -->
                                <div class="flex items-center justify-between mt-5 pt-4 border-t border-border-subtle/30">
                                    <span class="font-bold text-primary text-base">
                                        {{ formatPrice(menu.price) }}
                                    </span>
                                    <button
                                        @click="addToCart(menu)"
                                        class="bg-primary hover:bg-white text-background px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 flex items-center gap-1 shadow-md hover:shadow-lg"
                                    >
                                        <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Toast Notification -->
            <Transition name="toast">
                <div v-if="showToast" class="fixed bottom-6 right-6 z-50 bg-surface border border-primary/30 shadow-[0_10px_25px_rgba(0,0,0,0.5)] rounded-xl p-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-primary text-sm">check</span>
                    </div>
                    <p class="text-on-surface text-sm font-bold">{{ toastMessage }}</p>
                </div>
            </Transition>
        </div>

    </CustomerLayout>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s ease;
}
.toast-enter-from {
    opacity: 0;
    transform: translateY(20px);
}
.toast-leave-to {
    opacity: 0;
    transform: translateY(20px);
}
</style>
