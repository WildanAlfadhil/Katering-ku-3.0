<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);

const isSidebarCollapsed = ref(false);
const isMobileSidebarOpen = ref(false);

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

onMounted(() => {
    if (localStorage.getItem('theme') === 'light' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: light)').matches)) {
        isLightMode.value = true;
        document.documentElement.classList.add('light');
    } else {
        isLightMode.value = false;
        document.documentElement.classList.remove('light');
    }
});

const navItems = [
    {
        label: 'Dashboard',
        routeName: 'customer.dashboard',
        icon: 'dashboard',
    },
    {
        label: 'Menu Katering',
        routeName: 'customer.menu',
        icon: 'restaurant_menu',
    },
    {
        label: 'Keranjang Belanja',
        routeName: 'customer.cart',
        icon: 'shopping_cart',
    },
    {
        label: 'Pesanan Saya',
        routeName: 'customer.orders',
        icon: 'receipt_long',
    },
];

const toggleSidebar = () => {
    isSidebarCollapsed.value = !isSidebarCollapsed.value;
};

const closeMobileSidebar = () => {
    isMobileSidebarOpen.value = false;
};
</script>

<template>
    <div class="flex h-screen bg-background overflow-hidden font-sans">

        <!-- Mobile Overlay -->
        <div
            v-if="isMobileSidebarOpen"
            class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm lg:hidden"
            @click="closeMobileSidebar"
        ></div>

        <!-- ======= SIDEBAR ======= -->
        <aside
            :class="[
                'fixed top-0 left-0 h-full z-30 flex flex-col bg-surface border-r border-border-subtle transition-transform duration-300 ease-in-out shrink-0',
                isSidebarCollapsed ? 'lg:w-[72px]' : 'lg:w-64',
                'w-64',
                isMobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
            ]"
        >
            <!-- Logo Area -->
            <div class="flex items-center px-4 py-5 border-b border-border-subtle/50 shrink-0 overflow-hidden" :class="isSidebarCollapsed ? 'justify-center' : 'gap-3'">
                <div class="shrink-0 w-9 h-9 rounded-lg bg-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-background text-lg" style="font-variation-settings: 'FILL' 1;">soup_kitchen</span>
                </div>
                <Transition name="fade-slide">
                    <div v-if="!isSidebarCollapsed" class="flex items-center gap-2 overflow-hidden flex-1 min-w-0">
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-primary text-sm leading-tight whitespace-nowrap">Kateringku</p>
                            <p class="text-text-secondary text-xs whitespace-nowrap">Panel Pelanggan</p>
                        </div>
                        <!-- Theme Toggle Button (Inside Sidebar) -->
                        <button
                            @click="toggleTheme"
                            class="shrink-0 text-text-secondary hover:text-primary transition-colors duration-200 p-1 rounded-md hover:bg-surface-variant/40"
                            title="Ganti Tema"
                        >
                            <span v-if="isLightMode" class="material-symbols-outlined text-lg">light_mode</span>
                            <span v-else class="material-symbols-outlined text-lg">dark_mode</span>
                        </button>
                        
                        <!-- Collapse toggle icon beside title -->
                        <button
                            @click="toggleSidebar"
                            class="hidden lg:flex shrink-0 text-text-secondary hover:text-primary transition-colors duration-200 p-1 rounded-md hover:bg-surface-variant/40"
                            title="Ciutkan Sidebar"
                        >
                            <span class="material-symbols-outlined text-lg">keyboard_double_arrow_left</span>
                        </button>
                    </div>
                </Transition>
                <!-- Expand button when collapsed -->
                <button
                    v-if="isSidebarCollapsed"
                    @click="toggleSidebar"
                    class="hidden lg:flex text-text-secondary hover:text-primary transition-colors duration-200"
                    title="Buka Sidebar"
                >
                    <span class="material-symbols-outlined text-xl">keyboard_double_arrow_right</span>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
                <Link
                    v-for="item in navItems"
                    :key="item.routeName"
                    :href="route(item.routeName)"
                    :title="isSidebarCollapsed ? item.label : ''"
                    :class="[
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors duration-200 group relative',
                        route().current(item.routeName)
                            ? 'bg-primary/10 text-primary border border-primary/20 shadow-sm'
                            : 'text-text-secondary hover:bg-surface-variant hover:text-on-surface',
                        isSidebarCollapsed ? 'justify-center' : ''
                    ]"
                >
                    <!-- Active Indicator Bar -->
                    <div
                        v-if="route().current(item.routeName)"
                        class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-primary rounded-r"
                    ></div>

                    <span
                        class="material-symbols-outlined text-xl shrink-0"
                        :style="route().current(item.routeName) ? `font-variation-settings: 'FILL' 1` : ''"
                    >{{ item.icon }}</span>

                    <Transition name="fade-slide">
                        <span v-if="!isSidebarCollapsed" class="block text-sm font-medium whitespace-nowrap overflow-hidden">
                            {{ item.label }}
                        </span>
                    </Transition>

                </Link>
            </nav>

            <!-- Bottom: User Profile -->
            <div class="shrink-0 border-t border-border-subtle/50 p-3 space-y-2">
                <!-- User Card as Profile Link -->
                <Link
                    :href="route('profile.edit')"
                    :title="isSidebarCollapsed ? 'Profil Saya' : ''"
                    class="flex items-center rounded-lg px-3 py-2 bg-surface-variant/40 hover:bg-surface-variant/80 transition-colors gap-3 overflow-hidden group"
                    :class="isSidebarCollapsed ? 'justify-center' : ''"
                >
                    <!-- Avatar -->
                    <div class="shrink-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary font-bold text-xs overflow-hidden">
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
                    <Transition name="fade-slide">
                        <div v-if="!isSidebarCollapsed" class="flex-1 overflow-hidden min-w-0">
                            <p class="text-on-surface text-xs font-bold truncate">{{ user.name }}</p>
                            <p class="text-on-surface opacity-100 text-xs truncate">{{ user.email }}</p>
                        </div>
                    </Transition>
                </Link>

                <!-- Logout Link -->
                <div :class="isSidebarCollapsed ? 'flex flex-col items-center gap-1' : 'space-y-1'">
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        :title="isSidebarCollapsed ? 'Keluar' : ''"
                        class="flex items-center gap-3 w-full px-3 py-1.5 rounded-lg text-text-secondary hover:bg-red-500/10 hover:text-red-400 transition-colors duration-200 text-sm"
                        :class="isSidebarCollapsed ? 'justify-center' : ''"
                    >
                        <span class="material-symbols-outlined text-base shrink-0">logout</span>
                        <Transition name="fade-slide">
                            <span v-if="!isSidebarCollapsed" class="block whitespace-nowrap overflow-hidden">Keluar</span>
                        </Transition>
                    </Link>
                </div>
            </div>
        </aside>

        <!-- ======= MAIN CONTENT AREA ======= -->
        <!-- On mobile sidebar is fixed overlay, so content takes full width -->
        <!-- On desktop, content shrinks to accommodate sidebar -->
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden w-full"
            :class="isSidebarCollapsed ? 'lg:ml-[72px]' : 'lg:ml-64'"
        >

            <!-- Top Bar (Mobile hamburger + Page Header slot) -->
            <header class="shrink-0 bg-surface border-b border-border-subtle/50 px-4 lg:px-6 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <!-- Mobile Hamburger -->
                    <button
                        @click="isMobileSidebarOpen = !isMobileSidebarOpen"
                        class="lg:hidden text-text-secondary hover:text-on-surface transition-colors shrink-0 p-1 rounded-lg hover:bg-surface-variant"
                    >
                        <span class="material-symbols-outlined text-2xl">menu</span>
                    </button>

                    <!-- Page header slot content -->
                    <div class="flex-1 min-w-0">
                        <slot name="header" />
                    </div>
                </div>
            </header>

            <!-- Scrollable Page Content -->
            <main class="flex-1 overflow-y-auto">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: opacity 0.2s ease;
}
.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
}
</style>
