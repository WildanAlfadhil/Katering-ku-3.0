<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="text-center mb-xl">
            <h2 class="font-h2 text-h2 mb-sm text-text-primary">Buat Akun Baru</h2>
            <p class="font-body-md text-text-secondary">Daftar untuk mulai memesan menu favorit Anda.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-lg">
            <div class="space-y-xs text-left">
                <label class="font-label-sm text-label-sm text-text-secondary uppercase tracking-wider" for="name">Nama Lengkap</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-text-secondary group-focus-within:text-primary transition-colors">person</span>
                    <input 
                        id="name" 
                        type="text" 
                        class="w-full bg-background border border-border-subtle text-text-primary py-md pl-[48px] pr-md rounded-lg focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-all placeholder:text-text-secondary/30" 
                        v-model="form.name" 
                        placeholder="John Doe" 
                        required 
                        autofocus
                        autocomplete="name"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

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
                        autocomplete="username"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="space-y-xs text-left">
                <label class="font-label-sm text-label-sm text-text-secondary uppercase tracking-wider" for="password">Kata Sandi</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-text-secondary group-focus-within:text-primary transition-colors">lock</span>
                    <input 
                        id="password" 
                        type="password" 
                        class="w-full bg-background border border-border-subtle text-text-primary py-md pl-[48px] pr-md rounded-lg focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-all placeholder:text-text-secondary/30" 
                        v-model="form.password" 
                        placeholder="••••••••" 
                        required 
                        autocomplete="new-password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="space-y-xs text-left">
                <label class="font-label-sm text-label-sm text-text-secondary uppercase tracking-wider" for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-text-secondary group-focus-within:text-primary transition-colors">lock_reset</span>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        class="w-full bg-background border border-border-subtle text-text-primary py-md pl-[48px] pr-md rounded-lg focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-all placeholder:text-text-secondary/30" 
                        v-model="form.password_confirmation" 
                        placeholder="••••••••" 
                        required 
                        autocomplete="new-password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <button type="submit" :disabled="form.processing" class="w-full mt-4 bg-primary-container hover:bg-primary text-on-primary-container font-bold py-md px-lg rounded-full transform active:scale-[0.98] transition-all duration-200 shadow-lg shadow-primary-container/10 flex items-center justify-center gap-sm disabled:opacity-50">
                Daftar Sekarang
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </button>
        </form>

        <!-- Secondary Actions -->
        <div class="mt-2xl text-center space-y-lg">
            <p class="font-label-sm text-label-sm text-text-secondary pt-md">
                Sudah punya akun? 
                <Link :href="route('login')" class="text-primary hover:text-text-accent font-bold transition-colors">Masuk di sini</Link>
            </p>
        </div>
    </GuestLayout>
</template>
