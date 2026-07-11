<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import CartDrawer from '@/Components/CartDrawer.vue';
import CheckoutModal from '@/Components/CheckoutModal.vue';

const props = defineProps({
    menuItems: Array,
    testimonials: Array,
    orders: {
        type: Array,
        default: () => [],
    },
    favoriteMenus: {
        type: Array,
        default: () => [],
    },
    canLogin: Boolean,
    canRegister: Boolean,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const getColumn = (index) => {
    if (!props.testimonials || props.testimonials.length === 0) return [];
    const items = props.testimonials;
    const result = [];
    for (let i = index; i < items.length; i += 3) {
        result.push(items[i]);
    }
    return result.length > 0 ? result : items;
};
const firstColumn = computed(() => getColumn(0));
const secondColumn = computed(() => getColumn(1));
const thirdColumn = computed(() => getColumn(2));

const isLightMode = ref(false);

const toggleTheme = () => {
    isLightMode.value = !isLightMode.value;
    if (isLightMode.value) {
        document.documentElement.classList.add('light');
        localStorage.setItem('theme', 'light');
    } else {
        document.documentElement.classList.remove('light');
        localStorage.setItem('theme', 'dark');
    }
};

const cart = ref([]);
const isCartOpen = ref(false);
const isCheckoutOpen = ref(false);
const isMobileMenuOpen = ref(false);

const showAllMenus = ref(false);
const displayedMenuItems = computed(() => {
    if (!props.menuItems) return [];
    return showAllMenus.value ? props.menuItems : props.menuItems.slice(0, 6);
});

// Account Dropdown State
const isProfileDropdownOpen = ref(false);

const toggleProfileDropdown = () => {
    isProfileDropdownOpen.value = !isProfileDropdownOpen.value;
};

const closeProfileDropdown = () => {
    isProfileDropdownOpen.value = false;
};

// Order Details Modal State (For Customer Order History)
const isOrderDetailOpen = ref(false);
const selectedOrder = ref(null);

const openOrderDetailModal = (order) => {
    selectedOrder.value = order;
    isOrderDetailOpen.value = true;
};

const closeOrderDetailModal = () => {
    isOrderDetailOpen.value = false;
    selectedOrder.value = null;
};

// Toast Notification
const toastMessage = ref('');
const showToast = ref(false);

const triggerToast = (message) => {
    toastMessage.value = message;
    showToast.value = true;
    setTimeout(() => {
        showToast.value = false;
    }, 3000);
};

// Load cart on mount
onMounted(() => {
    if (localStorage.getItem('theme') === 'light') {
        isLightMode.value = true;
        document.documentElement.classList.add('light');
    }

    const savedCart = localStorage.getItem('kateringku_cart');
    if (savedCart) {
        try {
            cart.value = JSON.parse(savedCart);
        } catch (e) {
            localStorage.removeItem('kateringku_cart');
        }
    }
});

// Save cart helper
const saveCart = () => {
    localStorage.setItem('kateringku_cart', JSON.stringify(cart.value));
};

const totalCartItems = computed(() => {
    return cart.value.reduce((sum, item) => sum + item.quantity, 0);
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

const addToCart = (menuItem) => {
    const existingItem = cart.value.find(item => item.id === menuItem.id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.value.push({
            id: menuItem.id,
            name: menuItem.name,
            price: menuItem.price,
            image_url: menuItem.image_url,
            quantity: 1
        });
    }
    saveCart();
    triggerToast(`${menuItem.name} berhasil ditambahkan ke keranjang.`);
};

const updateQuantity = (itemId, quantity) => {
    const item = cart.value.find(item => item.id === itemId);
    if (item) {
        if (quantity <= 0) {
            removeItem(itemId);
        } else {
            item.quantity = quantity;
            saveCart();
        }
    }
};

const removeItem = (itemId) => {
    const item = cart.value.find(item => item.id === itemId);
    cart.value = cart.value.filter(item => item.id !== itemId);
    saveCart();
    if (item) {
        triggerToast(`${item.name} dihapus dari keranjang.`);
    }
};

const openCheckout = () => {
    isCartOpen.value = false;
    isCheckoutOpen.value = true;
};

const handleCheckoutSuccess = () => {
    cart.value = [];
    localStorage.removeItem('kateringku_cart');
    isCheckoutOpen.value = false;
    triggerToast('Pemesanan berhasil! Mengalihkan ke WhatsApp...');
    
    // Reload only orders to refresh the history list dynamically
    router.reload({ only: ['orders', 'favoriteMenus'] });
};
</script>

<template>
    <Head title="Katering Premium Rumahan" />

    <div class="bg-background text-on-background font-body-md antialiased overflow-x-hidden min-h-screen">
        
        <!-- Toast Notification -->
        <div
            v-if="showToast"
            class="fixed top-24 right-6 z-50 bg-primary text-background px-6 py-3 rounded-lg shadow-xl font-bold border border-white/20 transition-opacity duration-300 flex items-center gap-2"
        >
            <span class="material-symbols-outlined">notifications_active</span>
            {{ toastMessage }}
        </div>

        <!-- TopNavBar -->
        <nav class="fixed top-0 w-full z-40 bg-background/80 backdrop-blur-md transition-colors duration-300 ease-in-out border-b border-border-subtle/50">
            <div class="flex justify-between items-center px-6 py-4 max-w-7xl mx-auto">
                <Link :href="route('home')" class="font-h3 text-h3 text-primary italic tracking-tight hover:opacity-90 transition-opacity">Kateringku</Link>
                
                <!-- Navbar Links -->
                <div class="hidden md:flex gap-8 items-center">
                    <a class="text-primary font-bold border-b-2 border-primary pb-1 transition-colors duration-300 hover:opacity-80" href="#">Beranda</a>
                    <a class="text-on-surface-variant hover:text-primary font-bold hover:opacity-80 transition-all" href="#menu">Menu</a>
                    <a class="text-on-surface-variant hover:text-primary font-bold hover:opacity-80 transition-all" href="#testimonials">Testimonials</a>
                    
                    <!-- Dynamic Navbar Link based on login state -->
                    <a v-if="user && user.role === 'customer'" class="text-on-surface-variant hover:text-primary font-bold hover:opacity-80 transition-all" href="#history">History Pemesanan</a>
                    <a v-else class="text-on-surface-variant hover:text-primary font-bold hover:opacity-80 transition-all" href="#location">Our Location</a>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Dropdown Menu / Login links -->
                    <template v-if="user">
                        <div class="flex items-center gap-3">
                            <!-- Link to admin page if user is admin -->
                            <Link
                                v-if="user.role === 'admin'"
                                :href="route('admin.orders')"
                                class="text-xs text-text-accent border border-text-accent px-4 py-2 rounded-lg font-bold hover:bg-text-accent hover:text-background transition-all"
                            >
                                Admin Orders
                            </Link>

                            <!-- Account Profile Dropdown (For Customer) -->
                            <div v-else class="relative">
                                <button
                                    @click="toggleProfileDropdown"
                                    class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-border-subtle bg-surface hover:bg-surface-variant transition-colors text-xs font-semibold text-on-surface"
                                >
                                    <div class="w-6 h-6 rounded-full bg-primary/25 text-primary flex items-center justify-center font-bold text-[10px] overflow-hidden shrink-0">
                                        <img
                                            v-if="user.avatar"
                                            :src="'/storage/' + user.avatar"
                                            :alt="user.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <span v-else>
                                            {{ user.name.substring(0, 2).toUpperCase() }}
                                        </span>
                                    </div>
                                    <span class="hidden sm:inline max-w-[100px] truncate">{{ user.name }}</span>
                                    <span class="material-symbols-outlined text-xs text-text-secondary">arrow_drop_down</span>
                                </button>

                                <!-- Dropdown Menu -->
                                <div
                                    v-if="isProfileDropdownOpen"
                                    class="absolute right-0 mt-2 w-48 rounded-xl bg-surface border border-border-subtle shadow-xl py-2 z-50 text-left"
                                >
                                    <div class="px-4 py-2 border-b border-border-subtle/50 mb-1">
                                        <p class="text-xs font-bold text-on-surface truncate">{{ user.name }}</p>
                                        <p class="text-[10px] text-text-secondary truncate mt-0.5">{{ user.email }}</p>
                                    </div>
                                    
                                    <Link
                                        :href="route('profile.edit')"
                                        @click="closeProfileDropdown"
                                        class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-text-secondary hover:bg-surface-variant hover:text-on-surface transition-colors"
                                    >
                                        <span class="material-symbols-outlined text-sm">manage_accounts</span>
                                        Profil Saya
                                    </Link>

                                    <Link
                                        :href="route('logout')"
                                        method="post"
                                        as="button"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-xs font-medium text-red-400 hover:bg-red-500/10 transition-colors text-left"
                                    >
                                        <span class="material-symbols-outlined text-sm">logout</span>
                                        Keluar
                                    </Link>
                                </div>

                                <!-- Click Outside Overlay -->
                                <div v-if="isProfileDropdownOpen" class="fixed inset-0 z-40" @click="closeProfileDropdown"></div>
                            </div>
                        </div>
                    </template>
                    <!-- Theme Toggle Button -->
                    <button
                        @click="toggleTheme"
                        class="relative p-2 rounded-lg text-primary hover:text-text-accent transition-colors hidden md:flex items-center justify-center border border-border-subtle bg-surface shadow-sm"
                        :title="isLightMode ? 'Mode Gelap' : 'Mode Terang'"
                    >
                        <span class="material-symbols-outlined">
                            {{ isLightMode ? 'dark_mode' : 'light_mode' }}
                        </span>
                    </button>

                    <template v-if="user">
                        <button
                            @click="isCartOpen = true"
                            class="bg-primary text-background px-4 py-2 rounded-lg font-bold hover:opacity-80 transition-opacity text-xs"
                        >
                            Order Now
                        </button>
                    </template>
                    <template v-else-if="canLogin">
                        <Link
                            :href="route('login')"
                            class="bg-primary text-background px-4 py-2 rounded-lg font-bold hover:opacity-80 transition-opacity text-xs inline-flex items-center justify-center"
                        >
                            Order Now
                        </Link>
                    </template>

                    <!-- Mobile Hamburger Button -->
                    <button
                        @click="isMobileMenuOpen = !isMobileMenuOpen"
                        class="md:hidden p-2 rounded-lg text-primary hover:bg-surface-variant transition-colors flex items-center justify-center"
                    >
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div
                v-if="isMobileMenuOpen"
                class="md:hidden absolute top-full left-0 w-full bg-background border-b border-border-subtle/50 shadow-lg py-4 px-6 flex flex-col gap-4 transition-all duration-300"
            >
                <a @click="isMobileMenuOpen = false" class="text-on-surface-variant font-bold border-b border-border-subtle/30 pb-2 hover:text-primary" href="#">Beranda</a>
                <a @click="isMobileMenuOpen = false" class="text-on-surface-variant font-bold border-b border-border-subtle/30 pb-2 hover:text-primary" href="#menu">Menu</a>
                <a @click="isMobileMenuOpen = false" class="text-on-surface-variant font-bold border-b border-border-subtle/30 pb-2 hover:text-primary" href="#testimonials">Testimonials</a>
                
                <a v-if="user && user.role === 'customer'" @click="isMobileMenuOpen = false" class="text-on-surface-variant font-bold border-b border-border-subtle/30 pb-2 hover:text-primary" href="#history">History Pemesanan</a>
                <a v-else @click="isMobileMenuOpen = false" class="text-on-surface-variant font-bold border-b border-border-subtle/30 pb-2 hover:text-primary" href="#location">Our Location</a>

                <div class="flex items-center justify-between pt-2">
                    <span class="text-on-surface font-bold text-sm">Tema Tampilan</span>
                    <button
                        @click="toggleTheme"
                        class="p-2 rounded-lg text-primary border border-border-subtle bg-surface shadow-sm flex items-center gap-2 hover:bg-surface-variant"
                    >
                        <span class="material-symbols-outlined text-sm">
                            {{ isLightMode ? 'dark_mode' : 'light_mode' }}
                        </span>
                        <span class="text-xs font-bold">{{ isLightMode ? 'Gelap' : 'Terang' }}</span>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="relative pt-[140px] pb-24 px-6 min-h-screen flex items-center overflow-hidden">
            <!-- Background Image -->
            <img
                src="/images/hero-v3.jpg"
                alt="Background"
                class="absolute inset-0 h-full w-full object-cover object-center z-0 transition-opacity duration-700"
            />
            <!-- Dark Overlay for better readability on mobile, horizontal gradient on desktop -->
            <div class="hero-overlay absolute inset-0 bg-gradient-to-b md:bg-gradient-to-r from-background via-background/90 md:via-background/80 to-background/40 md:to-background/10 z-10"></div>
            <!-- Bottom Fade Overlay to smooth transition to the next section -->
            <div class="bottom-fade-overlay absolute inset-x-0 bottom-0 h-72 bg-gradient-to-t from-background to-transparent z-10"></div>

            <!-- Content Container -->
            <div class="relative w-full max-w-7xl mx-auto z-20">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center w-full">
                    <div class="flex flex-col gap-6 max-w-md">
                        <h1 class="font-h1 text-4xl sm:text-5xl md:text-h1 text-primary leading-tight tracking-tight">
                            Sajian Istimewa <br class="hidden sm:block" /> untuk Momen <br class="hidden sm:block" /> Keluarga Anda
                        </h1>
                        <p class="font-body-md text-lg md:text-xl text-text-secondary leading-relaxed">
                            Katering premium rumahan dengan cita rasa autentik dan penyajian elegan, khusus untuk merayakan kebersamaan bersama orang terkasih.
                        </p>
                        <!-- Custom Welcome message for logged in user -->
                        <div v-if="user && user.role === 'customer'" class="inline-flex items-center gap-2 bg-primary/10 border border-primary/25 rounded-full px-3 py-1 w-fit">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                            <span class="text-[10px] font-bold text-primary uppercase tracking-wider">Halo, {{ user.name }}!</span>
                        </div>
                        
                        <div class="mt-4">
                            <a
                                href="#menu"
                                class="inline-block bg-primary text-background px-6 py-3 rounded-lg font-bold shadow-md hover:shadow-lg hover:bg-white transition duration-200"
                            >
                                Lihat Menu
                            </a>
                        </div>
                    </div>
                    <!-- Empty right side to show the plate background -->
                    <div class="hidden md:block h-[400px]"></div>
                </div>
            </div>
        </header>

        <!-- Menu Section -->
        <section class="py-24 px-6 max-w-7xl mx-auto border-t border-border-subtle/50" id="menu">
            <div class="text-center mb-16">
                <h2 class="font-h2 text-h2 text-primary mb-2">Culinary Masterpieces</h2>
                <p class="font-body-md text-body-md text-text-secondary">Pilihan sajian terbaik untuk setiap perayaan.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Dynamic Card Loop -->
                <div
                    v-for="menu in displayedMenuItems"
                    :key="menu.id"
                    class="bg-surface rounded-xl overflow-hidden shadow-sm border border-border-subtle flex flex-col"
                >
                    <div class="h-64 overflow-hidden relative">
                        <img
                            :alt="menu.name"
                            class="object-cover w-full h-full"
                            :src="menu.image_url"
                        />
                        <div class="absolute top-4 right-4 bg-surface-container px-2.5 py-1 rounded-full flex items-center gap-1 shadow-md border border-border-subtle">
                            <span class="material-symbols-outlined text-text-accent text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="font-label-sm text-on-surface">{{ menu.rating }}</span>
                        </div>
                    </div>
                    
                    <div class="p-6 flex flex-col gap-4 flex-1">
                        <h3 class="font-h3 text-h3 text-text-accent">{{ menu.name }}</h3>
                        <p class="font-body-md text-body-md text-text-secondary line-clamp-3">{{ menu.description }}</p>
                        
                        <div class="mt-auto pt-4 flex justify-between items-center border-t border-border-subtle">
                            <span class="font-h3 text-h3 text-primary">{{ formatPrice(menu.price) }}</span>
                            <button
                                @click="addToCart(menu)"
                                class="text-primary hover:text-text-accent transition-colors flex items-center"
                                title="Tambahkan ke Keranjang"
                            >
                                <span class="material-symbols-outlined text-3xl">add_circle</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- See More Button -->
            <div v-if="menuItems && menuItems.length > 6" class="mt-12 text-center">
                <button
                    @click="showAllMenus = !showAllMenus"
                    class="inline-flex items-center gap-2 bg-surface-variant hover:bg-primary hover:text-background border border-border-subtle hover:border-primary text-on-surface px-8 py-3 rounded-full font-bold transition-all duration-300 shadow-sm hover:shadow-md group"
                >
                    <span>{{ showAllMenus ? 'Sembunyikan Menu' : 'Lihat Lebih Banyak' }}</span>
                    <span class="material-symbols-outlined text-sm transition-transform duration-300" :class="{ 'rotate-180': showAllMenus }">
                        expand_more
                    </span>
                </button>
            </div>

            <!-- grafik menu ter favorit (CSS/SVG chart) -->
            <div v-if="favoriteMenus && favoriteMenus.length > 0" class="mt-20 bg-surface p-8 rounded-2xl shadow-sm max-w-4xl mx-auto">
                <div class="flex items-center gap-3 mb-8 border-b border-border-subtle/30 pb-4">
                    <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">leaderboard</span>
                    <div>
                        <h3 class="font-h3 text-h3 text-primary font-bold">Menu Terfavorit Kateringku</h3>
                        <p class="text-xs text-text-secondary mt-1">Grafik performa menu berdasarkan jumlah pesanan porsi terbanyak pelanggan.</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div v-for="(item, index) in favoriteMenus" :key="item.id" class="space-y-2">
                        <div class="flex justify-between items-center text-xs font-bold">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 flex items-center justify-center rounded-full bg-primary/20 text-primary text-[10px] font-mono">
                                    #{{ index + 1 }}
                                </span>
                                <span class="text-on-surface text-sm">{{ item.name }}</span>
                            </div>
                            <span class="text-text-accent text-sm">{{ item.total_ordered }} Porsi Terjual</span>
                        </div>
                        
                        <!-- Horizontal Bar -->
                        <div class="w-full h-4 bg-background rounded-full overflow-hidden relative">
                            <div 
                                class="h-full bg-primary rounded-full transition-all duration-1000"
                                :style="{ width: `${(item.total_ordered / favoriteMenus[0].total_ordered) * 100}%` }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="bg-transparent py-24 relative overflow-hidden max-w-7xl mx-auto border-t border-border-subtle" id="testimonials">
            <div class="container px-4 z-10 mx-auto">
                <div class="flex flex-col items-center justify-center max-w-[540px] mx-auto mb-16">
                    <div class="flex justify-center">
                        <div class="border border-border-subtle py-1 px-4 rounded-full text-xs font-semibold tracking-wide uppercase text-text-secondary bg-surface-variant/50 transition-colors">
                            Testimonials
                        </div>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-h2 tracking-tight mt-6 text-center text-primary transition-colors">
                        Cerita Bahagia Mereka
                    </h2>
                    <p class="text-center mt-5 text-text-secondary font-body-md text-lg leading-relaxed max-w-sm transition-colors">
                        Kepercayaan keluarga Anda adalah kebanggaan kami.
                    </p>
                </div>

                <div 
                    class="flex justify-center gap-6 mt-10 max-h-[740px] overflow-hidden"
                    style="mask-image: linear-gradient(to bottom, transparent, black 10%, black 90%, transparent); -webkit-mask-image: linear-gradient(to bottom, transparent, black 10%, black 90%, transparent);"
                >
                    <!-- Column 1 -->
                    <div class="w-full max-w-xs">
                        <ul class="flex flex-col gap-6 pb-6 m-0 p-0 animate-marquee-15">
                            <template v-for="i in 2" :key="i">
                                <li 
                                    v-for="(testimonial, idx) in firstColumn" 
                                    :key="`c1-${i}-${idx}`"
                                    class="p-10 rounded-3xl border border-border-subtle shadow-lg shadow-black/5 bg-surface transition-all duration-300 hover:scale-105 hover:-translate-y-2 hover:shadow-2xl cursor-default group"
                                >
                                    <blockquote class="m-0 p-0">
                                        <!-- Stars -->
                                        <div class="flex items-center gap-1 mb-4 text-text-accent">
                                            <span
                                                v-for="star in 5"
                                                :key="star"
                                                class="material-symbols-outlined text-sm"
                                                :style="{ fontVariationSettings: star <= testimonial.rating ? `'FILL' 1` : `'FILL' 0` }"
                                            >
                                                star
                                            </span>
                                        </div>
                                        <p class="text-on-surface leading-relaxed font-body-md m-0 transition-colors duration-300 italic">
                                            "{{ testimonial.review }}"
                                        </p>
                                        <footer class="flex items-center gap-3 mt-6">
                                            <div class="h-10 w-10 shrink-0 rounded-full flex items-center justify-center bg-surface-variant text-primary font-bold ring-2 ring-border-subtle group-hover:ring-primary/30 transition-all duration-300 ease-in-out">
                                                {{ testimonial.avatar_text || testimonial.name.substring(0, 2).toUpperCase() }}
                                            </div>
                                            <div class="flex flex-col">
                                                <cite class="font-semibold not-italic tracking-tight leading-5 text-on-surface transition-colors duration-300">
                                                    {{ testimonial.name }}
                                                </cite>
                                                <span class="text-sm leading-5 tracking-tight text-text-secondary mt-0.5 transition-colors duration-300">
                                                    {{ testimonial.role }}
                                                </span>
                                            </div>
                                        </footer>
                                    </blockquote>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <!-- Column 2 -->
                    <div class="hidden md:block w-full max-w-xs">
                        <ul class="flex flex-col gap-6 pb-6 m-0 p-0 animate-marquee-19">
                            <template v-for="i in 2" :key="i">
                                <li 
                                    v-for="(testimonial, idx) in secondColumn" 
                                    :key="`c2-${i}-${idx}`"
                                    class="p-10 rounded-3xl border border-border-subtle shadow-lg shadow-black/5 bg-surface transition-all duration-300 hover:scale-105 hover:-translate-y-2 hover:shadow-2xl cursor-default group"
                                >
                                    <blockquote class="m-0 p-0">
                                        <!-- Stars -->
                                        <div class="flex items-center gap-1 mb-4 text-text-accent">
                                            <span
                                                v-for="star in 5"
                                                :key="star"
                                                class="material-symbols-outlined text-sm"
                                                :style="{ fontVariationSettings: star <= testimonial.rating ? `'FILL' 1` : `'FILL' 0` }"
                                            >
                                                star
                                            </span>
                                        </div>
                                        <p class="text-on-surface leading-relaxed font-body-md m-0 transition-colors duration-300 italic">
                                            "{{ testimonial.review }}"
                                        </p>
                                        <footer class="flex items-center gap-3 mt-6">
                                            <div class="h-10 w-10 shrink-0 rounded-full flex items-center justify-center bg-surface-variant text-primary font-bold ring-2 ring-border-subtle group-hover:ring-primary/30 transition-all duration-300 ease-in-out">
                                                {{ testimonial.avatar_text || testimonial.name.substring(0, 2).toUpperCase() }}
                                            </div>
                                            <div class="flex flex-col">
                                                <cite class="font-semibold not-italic tracking-tight leading-5 text-on-surface transition-colors duration-300">
                                                    {{ testimonial.name }}
                                                </cite>
                                                <span class="text-sm leading-5 tracking-tight text-text-secondary mt-0.5 transition-colors duration-300">
                                                    {{ testimonial.role }}
                                                </span>
                                            </div>
                                        </footer>
                                    </blockquote>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <!-- Column 3 -->
                    <div class="hidden lg:block w-full max-w-xs">
                        <ul class="flex flex-col gap-6 pb-6 m-0 p-0 animate-marquee-17">
                            <template v-for="i in 2" :key="i">
                                <li 
                                    v-for="(testimonial, idx) in thirdColumn" 
                                    :key="`c3-${i}-${idx}`"
                                    class="p-10 rounded-3xl border border-border-subtle shadow-lg shadow-black/5 bg-surface transition-all duration-300 hover:scale-105 hover:-translate-y-2 hover:shadow-2xl cursor-default group"
                                >
                                    <blockquote class="m-0 p-0">
                                        <!-- Stars -->
                                        <div class="flex items-center gap-1 mb-4 text-text-accent">
                                            <span
                                                v-for="star in 5"
                                                :key="star"
                                                class="material-symbols-outlined text-sm"
                                                :style="{ fontVariationSettings: star <= testimonial.rating ? `'FILL' 1` : `'FILL' 0` }"
                                            >
                                                star
                                            </span>
                                        </div>
                                        <p class="text-on-surface leading-relaxed font-body-md m-0 transition-colors duration-300 italic">
                                            "{{ testimonial.review }}"
                                        </p>
                                        <footer class="flex items-center gap-3 mt-6">
                                            <div class="h-10 w-10 shrink-0 rounded-full flex items-center justify-center bg-surface-variant text-primary font-bold ring-2 ring-border-subtle group-hover:ring-primary/30 transition-all duration-300 ease-in-out">
                                                {{ testimonial.avatar_text || testimonial.name.substring(0, 2).toUpperCase() }}
                                            </div>
                                            <div class="flex flex-col">
                                                <cite class="font-semibold not-italic tracking-tight leading-5 text-on-surface transition-colors duration-300">
                                                    {{ testimonial.name }}
                                                </cite>
                                                <span class="text-sm leading-5 tracking-tight text-text-secondary mt-0.5 transition-colors duration-300">
                                                    {{ testimonial.role }}
                                                </span>
                                            </div>
                                        </footer>
                                    </blockquote>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dynamic Bottom Section based on login state -->
        <!-- IF Logged In Customer: Show Order History -->
        <section v-if="user && user.role === 'customer'" class="py-24 px-6 max-w-7xl mx-auto border-t border-border-subtle" id="history">
            <div class="text-center mb-16">
                <h2 class="font-h2 text-h2 text-primary mb-2">Riwayat Pesanan Saya</h2>
                <p class="font-body-md text-body-md text-text-secondary">Pantau status pengiriman dan riwayat transaksi katering Anda.</p>
            </div>

            <!-- Empty State for Orders -->
            <div v-if="orders.length === 0" class="flex flex-col items-center justify-center py-16 bg-surface border border-border-subtle/40 rounded-2xl">
                <span class="material-symbols-outlined text-5xl text-text-secondary mb-4">receipt_long</span>
                <p class="text-text-secondary font-semibold">Belum Ada Pesanan</p>
                <p class="text-xs text-text-secondary/80 mt-1 mb-4">Silakan tambahkan menu di atas ke keranjang dan lakukan pemesanan.</p>
                <a
                    href="#menu"
                    class="bg-primary hover:bg-white text-background px-5 py-2 rounded-xl font-bold text-xs transition-all duration-200"
                >
                    Mulai Belanja
                </a>
            </div>

            <!-- Orders Table List -->
            <div v-else class="bg-surface border border-border-subtle/50 rounded-2xl overflow-hidden shadow-lg">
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
                        <tbody class="divide-y divide-border-subtle/30 text-on-surface">
                            <tr
                                v-for="order in orders"
                                :key="order.id"
                                class="hover:bg-surface-variant/20 transition-colors"
                            >
                                <td class="px-6 py-4 font-bold">#{{ order.id }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium">{{ order.customer_name }}</div>
                                    <div class="text-[10px] text-text-secondary mt-0.5">{{ order.customer_phone }}</div>
                                </td>
                                <td class="px-6 py-4">{{ formatDate(order.delivery_date) }}</td>
                                <td class="px-6 py-4 font-bold text-primary">{{ formatPrice(order.total_price) }}</td>
                                <td class="px-6 py-4">
                                    <span :class="['px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider', getStatusClass(order.status)]">
                                        {{ getStatusText(order.status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button
                                        @click="openOrderDetailModal(order)"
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
        </section>

        <!-- IF Guest: Show Our Location & Map -->
        <section v-else class="py-24 px-6 max-w-7xl mx-auto border-t border-border-subtle" id="location">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="flex flex-col gap-6">
                    <h2 class="font-h2 text-h2 text-primary">Kunjungi Dapur Kami</h2>
                    <p class="font-body-md text-body-md text-text-secondary">Konsultasikan kebutuhan katering untuk acara spesial Anda secara langsung atau hubungi kami melalui WhatsApp untuk pemesanan dengan cepat.</p>
                    
                    <div class="flex flex-col gap-4 mt-2">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary mt-1">location_on</span>
                            <div>
                                <p class="font-label-sm text-on-surface font-bold">Kateringku - Katering Premium Rumahan</p>
                                <p class="font-body-md text-text-secondary">Sesuai titik Google Maps di samping</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary mt-1">schedule</span>
                            <div>
                                <p class="font-label-sm text-on-surface font-bold">Jam Operasional</p>
                                <p class="font-body-md text-text-secondary">Senin - Minggu: 08.00 - 20.00 WIB</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a
                            href="https://api.whatsapp.com/send?phone=6289529971254&text=Halo%20Kateringku%2C%20saya%20ingin%20bertanya%20mengenai%20pesanan%20katering.%0A%0ANama%3A%20%0AKeperluan%20Acara%3A%20%0ATanggal%20Acara%3A%20"
                            target="_blank"
                            class="inline-flex bg-primary text-background px-6 py-3 rounded-lg font-bold items-center gap-2 hover:opacity-90 transition-opacity text-sm shadow-md"
                        >
                            <span class="material-symbols-outlined">chat</span>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>

                <div class="h-[400px] w-full rounded-xl overflow-hidden border border-border-subtle relative bg-surface-variant flex items-center justify-center">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3961.326436498292!2d108.8032278749959!3d-6.851417593146915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwNTEnMDUuMSJTIDEwOMKwNDgnMjAuOSJF!5e0!3m2!1sen!2sid!4v1783689591536!5m2!1sen!2sid" 
                        class="w-full h-full border-0" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="relative border-t border-border-subtle bg-background transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-6 py-16 md:px-8">
                <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
                    
                    <!-- Newsletter -->
                    <div class="relative">
                        <h2 class="mb-4 font-h3 text-3xl font-bold text-primary tracking-tight">Kateringku</h2>
                        <p class="mb-6 font-body-md text-text-secondary">
                            Katering Premium Rumahan. Dapatkan penawaran eksklusif dan info menu terbaru kami.
                        </p>
                        <form class="relative flex items-center">
                            <input
                                type="email"
                                placeholder="Masukkan email Anda"
                                class="w-full bg-surface-variant/30 border border-border-subtle rounded-full px-4 py-2 text-sm text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all pr-12 backdrop-blur-sm"
                            />
                            <button
                                type="submit"
                                class="absolute right-1 top-1 bottom-1 w-8 h-8 rounded-full bg-primary text-background flex items-center justify-center hover:scale-105 transition-transform"
                                aria-label="Berlangganan"
                                @click.prevent="triggerToast('Terima kasih telah berlangganan!')"
                            >
                                <span class="material-symbols-outlined text-sm">send</span>
                            </button>
                        </form>
                        <div class="absolute -right-4 top-0 h-24 w-24 rounded-full bg-primary/10 blur-2xl pointer-events-none" />
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="mb-4 text-lg font-bold text-on-surface">Tautan Cepat</h3>
                        <nav class="space-y-3 text-sm font-body-md">
                            <a href="#menu" class="block text-text-secondary hover:text-primary transition-colors">Menu Katering</a>
                            <a href="#testimonials" class="block text-text-secondary hover:text-primary transition-colors">Testimoni</a>
                            <a href="#location" class="block text-text-secondary hover:text-primary transition-colors">Lokasi Kami</a>
                            <Link :href="route('terms')" class="block text-text-secondary hover:text-primary transition-colors">Syarat & Ketentuan</Link>
                            <Link :href="route('privacy')" class="block text-text-secondary hover:text-primary transition-colors">Kebijakan Privasi</Link>
                        </nav>
                    </div>

                    <!-- Contact Us -->
                    <div>
                        <h3 class="mb-4 text-lg font-bold text-on-surface">Hubungi Kami</h3>
                        <address class="space-y-3 text-sm font-body-md text-text-secondary not-italic">
                            <p class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-base mt-0.5 shrink-0">location_on</span> 
                                Kateringku - Katering Premium Rumahan, Jakarta
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-base shrink-0">phone</span> 
                                +62 895 2997 1254
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-base shrink-0">mail</span> 
                                hello@kateringku.com
                            </p>
                        </address>
                    </div>

                    <!-- Follow Us & Socials -->
                    <div class="relative">
                        <h3 class="mb-4 text-lg font-bold text-on-surface">Ikuti Kami</h3>
                        <div class="mb-6 flex flex-wrap gap-4">
                            <!-- Social Icons -->
                            <a href="#" class="socialContainer containerOne" aria-label="Instagram">
                                <svg class="socialSvg instagramSvg" viewBox="0 0 16 16">
                                    <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"></path>
                                </svg>
                            </a>
                            <a href="#" class="socialContainer containerTwo" aria-label="Twitter">
                                <svg class="socialSvg twitterSvg" viewBox="0 0 16 16">
                                    <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"></path>
                                </svg>
                            </a>
                            <a href="#" class="socialContainer containerThree" aria-label="LinkedIn">
                                <svg class="socialSvg linkdinSvg" viewBox="0 0 448 512">
                                    <path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path>
                                </svg>
                            </a>
                            <a href="https://api.whatsapp.com/send?phone=6289529971254&text=Halo%20Kateringku%2C%20saya%20ingin%20bertanya%20mengenai%20pesanan%20katering.%0A%0ANama%3A%20%0AKeperluan%20Acara%3A%20%0ATanggal%20Acara%3A%20" target="_blank" class="socialContainer containerFour" aria-label="WhatsApp">
                                <svg class="socialSvg whatsappSvg" viewBox="0 0 16 16">
                                    <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"></path>
                                </svg>
                            </a>
                        </div>
                        
                        <template v-if="user">
                            <button
                                @click="isCartOpen = true"
                                class="inline-flex w-full sm:w-auto justify-center bg-primary text-background px-6 py-3 rounded-lg font-bold items-center gap-2 hover:opacity-90 transition-opacity text-sm shadow-md"
                            >
                                <span class="material-symbols-outlined text-base">shopping_cart</span>
                                Pesan Sekarang
                            </button>
                        </template>
                        <template v-else-if="canLogin">
                            <Link
                                :href="route('login')"
                                class="inline-flex w-full sm:w-auto justify-center bg-primary text-background px-6 py-3 rounded-lg font-bold items-center gap-2 hover:opacity-90 transition-opacity text-sm shadow-md"
                            >
                                <span class="material-symbols-outlined text-base">shopping_cart</span>
                                Pesan Sekarang
                            </Link>
                        </template>
                    </div>
                </div>
                
                <!-- Bottom Bar -->
                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-border-subtle/50 pt-8 text-center md:flex-row font-body-md text-text-secondary">
                    <p class="text-sm">
                        © 2026 Kateringku. Hak Cipta Dilindungi.
                    </p>
                    <nav class="flex gap-6 text-sm">
                        <Link :href="route('privacy')" class="transition-colors hover:text-primary">Kebijakan Privasi</Link>
                        <Link :href="route('terms')" class="transition-colors hover:text-primary">Syarat Layanan</Link>
                        <Link :href="route('cookies')" class="transition-colors hover:text-primary">Pengaturan Cookie</Link>
                    </nav>
                </div>
            </div>
        </footer>

        <!-- Interactive Drawer & Modals -->
        <CartDrawer
            :is-open="isCartOpen"
            :cart="cart"
            @close="isCartOpen = false"
            @update-quantity="updateQuantity"
            @remove-item="removeItem"
            @checkout="openCheckout"
        />

        <CheckoutModal
            :is-open="isCheckoutOpen"
            :cart="cart"
            @close="isCheckoutOpen = false"
            @success="handleCheckoutSuccess"
        />

        <!-- ======= ORDER DETAIL MODAL FOR HISTORY ======= -->
        <Transition name="modal">
            <div v-if="isOrderDetailOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
                <div class="bg-surface border border-border-subtle w-full max-w-lg rounded-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
                    
                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-border-subtle/50 flex items-center justify-between">
                        <h3 class="font-bold text-primary text-base flex items-center gap-2">
                            <span class="material-symbols-outlined">receipt_long</span>
                            Detail Pesanan #{{ selectedOrder?.id }}
                        </h3>
                        <button @click="closeOrderDetailModal" class="text-text-secondary hover:text-on-surface">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <!-- Modal Body (Scrollable) -->
                    <div class="p-6 overflow-y-auto space-y-6 flex-1 text-on-surface text-left">
                        
                        <!-- Status and Summary info -->
                        <div class="flex items-center justify-between p-3 bg-surface-variant/40 border border-border-subtle/20 rounded-xl">
                            <div>
                                <p class="text-[10px] text-text-secondary font-bold uppercase tracking-wide">Status Pesanan</p>
                                <span :class="['inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider', getStatusClass(selectedOrder?.status)]">
                                    {{ getStatusText(selectedOrder?.status) }}
                                </span>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-text-secondary font-bold uppercase tracking-wide">Metode Bayar</p>
                                <p class="text-xs font-bold text-primary uppercase mt-1">Tunai / COD</p>
                            </div>
                        </div>

                        <!-- Recipient Delivery Info -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-primary uppercase tracking-wider border-b border-border-subtle/30 pb-1">Informasi Pengiriman</h4>
                            <div class="grid grid-cols-3 gap-2 text-xs">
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
                            <h4 class="text-xs font-bold text-primary uppercase tracking-wider border-b border-border-subtle/30 pb-1">Daftar Menu</h4>
                            <div class="space-y-3">
                                <div
                                    v-for="item in selectedOrder?.order_items"
                                    :key="item.id"
                                    class="flex items-center justify-between text-xs py-1"
                                >
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded bg-surface-variant flex items-center justify-center shrink-0 overflow-hidden">
                                            <img v-if="item.menu_item?.image_url" :src="item.menu_item?.image_url" class="w-full h-full object-cover" />
                                            <span v-else class="material-symbols-outlined text-text-secondary text-base">restaurant</span>
                                        </div>
                                        <div>
                                            <p class="font-bold text-on-surface">{{ item.menu_item?.name || 'Menu Terhapus' }}</p>
                                            <p class="text-text-secondary mt-0.5">{{ formatPrice(item.price) }} x{{ item.quantity }}</p>
                                        </div>
                                    </div>
                                    <span class="font-bold text-on-surface">{{ formatPrice(item.price * item.quantity) }}</span>
                                </div>
                            </div>
                            
                            <!-- Total Price -->
                            <div class="border-t border-border-subtle/50 pt-3 mt-4 flex justify-between items-center text-sm font-bold">
                                <span class="text-on-surface">Total Pembayaran</span>
                                <span class="text-primary text-base">{{ formatPrice(selectedOrder?.total_price) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-4 border-t border-border-subtle/50 bg-surface flex justify-end shrink-0">
                        <button
                            @click="closeOrderDetailModal"
                            class="bg-primary hover:bg-white text-background px-5 py-2 rounded-xl text-xs font-bold transition-all duration-200 shadow-md hover:shadow-lg"
                        >
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </Transition>
    </div>
</template>

<style>
/* Smooth scroll behavior for target sections */
html {
    scroll-behavior: smooth;
}
body {
    background-color: #0D211C;
    color: #ece1d1;
    transition: background-color 0.3s ease, color 0.3s ease;
}



.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.25s ease;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

/* for all social containers*/
.socialContainer {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background-color: rgb(44, 44, 44);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    transition-duration: 0.3s;
}

html.light .socialContainer {
    background-color: #e3e2e1;
}

html.light .socialSvg path {
    fill: #1a1c1c;
}

/* instagram*/
.containerOne:hover {
    background-color: #d62976;
    transition-duration: 0.3s;
}
/* twitter*/
.containerTwo:hover {
    background-color: #00acee;
    transition-duration: 0.3s;
}
/* linkdin*/
.containerThree:hover {
    background-color: #0072b1;
    transition-duration: 0.3s;
}
/* Whatsapp*/
.containerFour:hover {
    background-color: #128c7e;
    transition-duration: 0.3s;
}

html.light .socialContainer:hover .socialSvg path {
    fill: #ffffff;
}

.socialContainer:active {
    transform: scale(0.9);
    transition-duration: 0.3s;
}

.socialSvg {
    width: 17px;
}

.socialSvg path {
    fill: rgb(255, 255, 255);
    transition: fill 0.3s ease;
}

.socialContainer:hover .socialSvg {
    animation: slide-in-top 0.3s both;
}

@keyframes slide-in-top {
    0% {
        transform: translateY(-50px);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes marquee-up {
    0% { transform: translateY(0%); }
    100% { transform: translateY(-50%); }
}
.animate-marquee-15 {
    animation: marquee-up 15s linear infinite;
}
.animate-marquee-19 {
    animation: marquee-up 19s linear infinite;
}
.animate-marquee-17 {
    animation: marquee-up 17s linear infinite;
}
</style>
