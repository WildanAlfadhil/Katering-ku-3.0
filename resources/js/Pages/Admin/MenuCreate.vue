<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    category: 'Lainnya',
    name: '',
    price: '',
    image: null,
    rating: 5.0,
    description: '',
    is_available: true,
});

const handleImageUpload = (e) => {
    form.image = e.target.files[0];
};

const submitForm = () => {
    form.post(route('admin.menus.store'));
};
</script>

<template>
    <Head title="Tambah Menu Baru - Kateringku Admin" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-primary leading-tight">
                Manajemen Menu Katering
            </h2>
        </template>

        <section class="flex-grow p-lg md:p-xl bg-background relative custom-scrollbar">
            <!-- Decorative Subtle Ambient Glow -->
            <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-primary/5 blur-[120px] pointer-events-none rounded-full"></div>
            
            <div class="max-w-4xl mx-auto space-y-xl relative z-10">
                <!-- Breadcrumbs & Header -->
                <div class="space-y-xs">
                    <nav class="flex items-center gap-xs text-on-surface-variant font-label-sm text-label-sm">
                        <Link :href="route('admin.menus')" class="hover:text-primary">Menu Management</Link>
                        <span class="material-symbols-outlined text-xs" data-icon="chevron_right">chevron_right</span>
                        <span class="text-primary font-bold">Tambah Menu Baru</span>
                    </nav>
                    <h2 class="font-h2 text-h2 text-text-primary serif-text">Tambah Menu Baru</h2>
                    <p class="text-on-surface-variant font-body-md text-body-md max-w-xl">
                        Tambahkan kreasi kuliner terbaru Anda ke dalam katalog premium. Pastikan detail menu lengkap untuk memberikan informasi terbaik bagi pelanggan.
                    </p>
                </div>

                <!-- Premium Form Card -->
                <div class="bg-surface rounded-xl p-lg md:p-2xl shadow-xl border border-border-subtle relative overflow-hidden group">
                    <!-- Subtle pattern overlay -->
                    <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[radial-gradient(#ffe1a7_1px,transparent_1px)] [background-size:20px_20px]"></div>
                    
                    <form @submit.prevent="submitForm" class="space-y-xl relative">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
                            
                            <!-- Kategori -->
                            <div class="space-y-sm">
                                <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider transition-colors" :class="{'text-primary': form.category}" for="category">Kategori</label>
                                <div class="relative">
                                    <select 
                                        id="category" 
                                        v-model="form.category"
                                        class="w-full bg-background border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 appearance-none font-body-md text-body-md"
                                    >
                                        <option value="Nasi Arab">Nasi Arab</option>
                                        <option value="Nasi Kotak">Nasi Kotak</option>
                                        <option value="Nasi Tumpeng">Nasi Tumpeng</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant" data-icon="expand_more">expand_more</span>
                                </div>
                                <span v-if="form.errors.category" class="text-error text-xs font-bold">{{ form.errors.category }}</span>
                            </div>

                            <!-- Nama Menu -->
                            <div class="space-y-sm">
                                <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider transition-colors" :class="{'text-primary': form.name}" for="menu_name">Nama Menu</label>
                                <input 
                                    id="menu_name" 
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Contoh: Nasi Goreng Spesial"
                                    class="w-full bg-background border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 font-body-md text-body-md placeholder:text-on-surface-variant/40"
                                />
                                <span v-if="form.errors.name" class="text-error text-xs font-bold">{{ form.errors.name }}</span>
                            </div>

                            <!-- Harga -->
                            <div class="space-y-sm">
                                <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider transition-colors" :class="{'text-primary': form.price}" for="price">Harga (Rupiah)</label>
                                <div class="relative">
                                    <span class="absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant font-bold">Rp</span>
                                    <input 
                                        id="price" 
                                        v-model="form.price"
                                        type="number"
                                        placeholder="Contoh: 35000"
                                        class="w-full bg-background border border-border-subtle rounded-lg pl-[48px] pr-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 font-body-md text-body-md placeholder:text-on-surface-variant/40"
                                    />
                                </div>
                                <span v-if="form.errors.price" class="text-error text-xs font-bold">{{ form.errors.price }}</span>
                            </div>

                            <!-- Rating -->
                            <div class="space-y-sm">
                                <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider transition-colors" :class="{'text-primary': form.rating}" for="rating">Rating Bintang (1.0 - 5.0)</label>
                                <div class="relative">
                                    <input 
                                        id="rating" 
                                        v-model="form.rating"
                                        type="number"
                                        step="0.1" min="1" max="5"
                                        placeholder="5.0"
                                        class="w-full bg-background border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 font-body-md text-body-md placeholder:text-on-surface-variant/40"
                                    />
                                    <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-primary" data-icon="star" style="font-variation-settings: 'FILL' 1;">star</span>
                                </div>
                                <span v-if="form.errors.rating" class="text-error text-xs font-bold">{{ form.errors.rating }}</span>
                            </div>

                            <!-- Unggah Foto -->
                            <div class="col-span-full space-y-sm">
                                <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider transition-colors" :class="{'text-primary': form.image}" for="image">Unggah Foto / Gambar</label>
                                <div class="relative">
                                    <input 
                                        id="image" 
                                        type="file"
                                        accept="image/*"
                                        @change="handleImageUpload"
                                        class="w-full bg-background border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 font-body-md text-body-md file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20"
                                    />
                                </div>
                                <p class="text-[11px] text-on-surface-variant/60 italic px-xs">Unggah gambar berkualitas tinggi (min. 1200x800 px, maks 2MB) untuk tampilan optimal.</p>
                                <span v-if="form.errors.image" class="text-error text-xs font-bold">{{ form.errors.image }}</span>
                            </div>

                            <!-- Deskripsi -->
                            <div class="col-span-full space-y-sm">
                                <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider transition-colors" :class="{'text-primary': form.description}" for="description">Deskripsi Menu</label>
                                <textarea 
                                    id="description" 
                                    v-model="form.description"
                                    rows="4"
                                    placeholder="Tuliskan detail komposisi menu, rasa, dan porsi..."
                                    class="w-full bg-background border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 font-body-md text-body-md placeholder:text-on-surface-variant/40 resize-none"
                                ></textarea>
                                <span v-if="form.errors.description" class="text-error text-xs font-bold">{{ form.errors.description }}</span>
                            </div>

                            <!-- Status Ketersediaan -->
                            <div class="col-span-full">
                                <div class="bg-background/40 p-lg rounded-xl border border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-md group-hover:border-primary/20 transition-colors">
                                    <div>
                                        <h4 class="font-label-sm text-label-sm text-text-primary">Status Ketersediaan Menu</h4>
                                        <p class="text-label-sm text-on-surface-variant/70">Aktifkan untuk menampilkan menu di portal pelanggan.</p>
                                    </div>
                                    <div class="relative w-full sm:w-auto min-w-[160px]">
                                        <select 
                                            id="status" 
                                            v-model="form.is_available"
                                            class="w-full bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:ring-primary focus:border-primary transition-all duration-200 appearance-none font-body-md text-body-md font-bold"
                                        >
                                            <option :value="true">Tersedia</option>
                                            <option :value="false">Habis</option>
                                        </select>
                                        <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-primary" data-icon="arrow_drop_down">arrow_drop_down</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-end gap-md pt-lg border-t border-border-subtle">
                            <Link :href="route('admin.menus')" class="w-full sm:w-auto px-lg py-sm text-text-accent font-bold hover:bg-surface-variant transition-colors rounded-lg border border-transparent text-center">
                                Batalkan
                            </Link>
                            <button 
                                type="submit"
                                :disabled="form.processing"
                                class="w-full sm:w-auto px-2xl py-sm bg-primary-container text-background font-bold rounded-lg shadow-[0_4px_14px_0_rgba(251,191,36,0.39)] hover:bg-secondary-fixed transition-all hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-sm"
                            >
                                <span class="material-symbols-outlined" data-icon="add_circle">add_circle</span>
                                {{ form.processing ? 'Menyimpan...' : 'Tambah Menu' }}
                            </button>
                        </div>
                    </form>
                </div>



            </div>
        </section>
    </AuthenticatedLayout>
</template>

<style scoped>
select {
    color-scheme: dark;
}
.serif-text {
    font-family: 'Playfair Display', serif;
}
</style>
