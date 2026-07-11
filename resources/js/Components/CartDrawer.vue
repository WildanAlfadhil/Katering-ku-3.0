<script setup>
import { computed } from 'vue';

const props = defineProps({
    isOpen: Boolean,
    cart: Array,
});

const emit = defineEmits(['close', 'update-quantity', 'remove-item', 'checkout']);

const subtotal = computed(() => {
    return props.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
});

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
    <div
        v-if="isOpen"
        class="fixed inset-0 z-50 overflow-hidden"
        aria-labelledby="slide-over-title"
        role="dialog"
        aria-modal="true"
    >
        <div class="absolute inset-0 overflow-hidden">
            <!-- Background backdrop, show/hide based on slide-over state. -->
            <div
                class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity duration-300"
                @click="emit('close')"
            ></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <!-- Slide-over panel -->
                <div
                    class="pointer-events-auto w-screen max-w-md transform bg-surface border-l border-border-subtle transition-transform duration-300 ease-in-out"
                    :class="isOpen ? 'translate-x-0' : 'translate-x-full'"
                >
                    <div class="flex h-full flex-col overflow-y-scroll shadow-2xl">
                        <!-- Header -->
                        <div class="px-lg py-md border-b border-border-subtle flex items-center justify-between">
                            <h2 class="font-h3 text-h3 text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined">shopping_cart</span>
                                Keranjang Belanja
                            </h2>
                            <button
                                @click="emit('close')"
                                class="text-text-secondary hover:text-white transition-colors"
                            >
                                <span class="material-symbols-outlined">close</span>
                            </button>
                        </div>

                        <!-- Content / Cart Items -->
                        <div class="flex-1 px-lg py-md divide-y divide-border-subtle/50 overflow-y-auto">
                            <div v-if="cart.length === 0" class="flex flex-col items-center justify-center h-64 text-center">
                                <span class="material-symbols-outlined text-text-secondary text-5xl mb-sm">shopping_cart_checkout</span>
                                <p class="text-text-secondary font-body-md">Keranjang Anda masih kosong.</p>
                                <button
                                    @click="emit('close')"
                                    class="mt-md text-primary hover:text-text-accent font-bold transition-colors"
                                >
                                    Mulai belanja
                                </button>
                            </div>

                            <div
                                v-else
                                v-for="item in cart"
                                :key="item.id"
                                class="flex py-md gap-md items-center"
                            >
                                <!-- Thumbnail -->
                                <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-lg border border-border-subtle">
                                    <img :src="item.image_url" :alt="item.name" class="h-full w-full object-cover" />
                                </div>

                                <!-- Item Details -->
                                <div class="flex-1 flex flex-col">
                                    <h4 class="font-bold text-on-surface line-clamp-1">{{ item.name }}</h4>
                                    <span class="text-primary font-bold text-sm">{{ formatPrice(item.price) }}</span>
                                    
                                    <!-- Quantity Controls -->
                                    <div class="flex items-center gap-sm mt-sm">
                                        <button
                                            @click="emit('update-quantity', item.id, item.quantity - 1)"
                                            class="w-6 h-6 rounded bg-surface-variant flex items-center justify-center hover:bg-border-subtle transition-colors text-on-surface"
                                            :disabled="item.quantity <= 1"
                                        >
                                            <span class="material-symbols-outlined text-sm">remove</span>
                                        </button>
                                        <span class="text-on-surface text-sm font-bold w-6 text-center">{{ item.quantity }}</span>
                                        <button
                                            @click="emit('update-quantity', item.id, item.quantity + 1)"
                                            class="w-6 h-6 rounded bg-surface-variant flex items-center justify-center hover:bg-border-subtle transition-colors text-on-surface"
                                        >
                                            <span class="material-symbols-outlined text-sm">add</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Subtotal & Remove -->
                                <div class="flex flex-col items-end justify-between h-16">
                                    <button
                                        @click="emit('remove-item', item.id)"
                                        class="text-error hover:text-red-400 transition-colors"
                                    >
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                    <span class="text-on-surface font-bold text-sm">{{ formatPrice(item.price * item.quantity) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div v-if="cart.length > 0" class="border-t border-border-subtle px-lg py-lg bg-surface-container flex flex-col gap-md">
                            <div class="flex justify-between items-center text-on-surface">
                                <span class="font-body-md text-text-secondary">Subtotal</span>
                                <span class="text-h3 font-h3 text-primary">{{ formatPrice(subtotal) }}</span>
                            </div>
                            <p class="text-xs text-text-secondary">
                                *Total di atas belum termasuk biaya pengiriman (jika ada).
                            </p>
                            <button
                                @click="emit('checkout')"
                                class="w-full bg-primary text-background py-md rounded-lg font-bold font-label-sm shadow-[0_4px_14px_0_rgba(251,191,36,0.39)] hover:bg-white transition duration-200 flex items-center justify-center gap-sm"
                            >
                                <span class="material-symbols-outlined font-bold">check_circle</span>
                                Lanjutkan Pemesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
