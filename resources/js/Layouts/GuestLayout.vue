<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center p-md font-body-md text-text-primary overflow-x-hidden bg-background">
        <!-- Atmospheric Background Decoration -->
        <div class="fixed inset-0 pointer-events-none z-0">
            <div class="absolute top-[-10%] left-[-5%] w-[40%] h-[40%] bg-primary/5 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-10%] right-[-5%] w-[30%] h-[30%] bg-secondary/5 blur-[100px] rounded-full"></div>
        </div>
        
        <!-- Main Content Canvas -->
        <main class="relative z-10 w-full max-w-lg flex flex-col items-center">
            <!-- Branding Identity -->
            <Link href="/" class="flex flex-col items-center mb-xl w-full">
                <h1 class="font-h1 text-h3 text-primary tracking-widest uppercase mb-xs">Kateringku</h1>
                <div class="h-px w-12 bg-primary/30"></div>
            </Link>
            
            <!-- Login Card -->
            <div class="w-full bg-surface p-xl md:p-2xl rounded-xl border border-border-subtle relative overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.4),0_0_15px_rgba(251,191,36,0.05)] focus-within:shadow-[0_20px_50px_rgba(0,0,0,0.4),0_0_25px_rgba(251,191,36,0.12)] transition-shadow duration-300">
                <!-- Subtle Gold Accent Line -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary-container/40 to-transparent"></div>
                
                <slot />
            </div>

            <!-- Footer Meta -->
            <footer class="mt-xl text-center w-full">
                <p class="font-label-sm text-label-sm text-text-secondary/40">
                    © 2026 Kateringku Premium Home Catering.
                </p>
                <div class="flex justify-center gap-md mt-sm text-label-sm text-text-secondary/30">
                    <a class="hover:text-primary transition-colors" href="#">Syarat</a>
                    <span class="">•</span>
                    <a class="hover:text-primary transition-colors" href="#">Privasi</a>
                </div>
            </footer>
        </main>
    </div>
</template>
