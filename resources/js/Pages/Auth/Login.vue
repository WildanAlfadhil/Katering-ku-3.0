<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <div class="text-center mb-xl">
            <h2 class="font-h2 text-h2 mb-sm text-text-primary">Selamat Datang Kembali</h2>
            <p class="font-body-md text-text-secondary">Masuk untuk melanjutkan pesanan Anda.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-lg">
            <div class="space-y-xs text-left">
                <label class="font-label-sm text-label-sm text-text-secondary uppercase tracking-wider" for="email">Email</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-text-secondary group-focus-within:text-primary transition-colors">mail</span>
                    <input 
                        id="email" 
                        type="email" 
                        class="w-full bg-background border border-border-subtle text-text-primary py-md pl-[48px] pr-md rounded-lg focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-all placeholder:text-text-secondary/30" 
                        v-model="form.email" 
                        placeholder="nama@email.com" 
                        required 
                        autofocus
                        autocomplete="username"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="space-y-xs text-left">
                <div class="flex justify-between items-center">
                    <label class="font-label-sm text-label-sm text-text-secondary uppercase tracking-wider" for="password">Kata Sandi</label>
                    <Link v-if="canResetPassword" :href="route('password.request')" class="font-label-sm text-label-sm text-primary hover:text-text-accent transition-colors">Lupa kata sandi?</Link>
                </div>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-text-secondary group-focus-within:text-primary transition-colors">lock</span>
                    <input 
                        id="password" 
                        type="password" 
                        class="w-full bg-background border border-border-subtle text-text-primary py-md pl-[48px] pr-md rounded-lg focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-all placeholder:text-text-secondary/30" 
                        v-model="form.password" 
                        placeholder="••••••••" 
                        required 
                        autocomplete="current-password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center space-x-sm pt-xs">
                <input id="remember" type="checkbox" v-model="form.remember" class="w-4 h-4 rounded border-border-subtle bg-background text-primary-container focus:ring-primary-container/50">
                <label class="font-label-sm text-label-sm text-text-secondary cursor-pointer hover:text-text-primary transition-colors" for="remember">Ingat saya</label>
            </div>

            <button type="submit" :disabled="form.processing" class="w-full bg-primary-container hover:bg-primary text-on-primary-container font-bold py-md px-lg rounded-full transform active:scale-[0.98] transition-all duration-200 shadow-lg shadow-primary-container/10 flex items-center justify-center gap-sm disabled:opacity-50">
                Masuk Sekarang
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </button>
        </form>

        <!-- Secondary Actions -->
        <div class="mt-2xl text-center space-y-lg">
            <div class="flex flex-col gap-md w-full">
                <a :href="route('google.login')" class="flex items-center justify-center gap-sm py-md border border-border-subtle rounded-full bg-white hover:bg-gray-50 transition-colors w-full cursor-pointer">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span class="text-label-sm font-body-md text-black">Continue with Google</span>
                </a>
            </div>

            <p class="font-label-sm text-label-sm text-text-secondary pt-md">
                Belum punya akun? 
                <Link :href="route('register')" class="text-primary hover:text-text-accent font-bold transition-colors">Daftar di sini</Link>
            </p>
            
            <div class="pt-2">
                <Link :href="route('home')" class="inline-flex items-center gap-2 text-text-secondary hover:text-primary transition-colors font-label-sm text-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Kembali ke Beranda
                </Link>
            </div>
        </div>
    </GuestLayout>
</template>
