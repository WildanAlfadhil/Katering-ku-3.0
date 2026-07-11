<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    testimonials: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

const form = useForm({
    name: '',
    role: '',
    rating: 5.0,
    review: '',
    avatar_text: '',
    is_visible: true,
});

const openCreateModal = () => {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.clearErrors();
    isModalOpen.value = true;
};

const openEditModal = (testimonial) => {
    isEditing.value = true;
    editingId.value = testimonial.id;
    form.clearErrors();
    form.name = testimonial.name;
    form.role = testimonial.role;
    form.rating = testimonial.rating;
    form.review = testimonial.review;
    form.avatar_text = testimonial.avatar_text || '';
    form.is_visible = testimonial.is_visible;
    isModalOpen.value = true;
};

const submitForm = () => {
    if (isEditing.value) {
        form.patch(route('admin.testimonials.update', editingId.value), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.testimonials.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteTestimonial = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus testimoni ini?')) {
        form.delete(route('admin.testimonials.destroy', id));
    }
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const renderStars = (rating) => {
    return Math.round(rating);
};
</script>

<template>
    <Head title="Kelola Testimoni - Kateringku Admin" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-3 w-full">
                <h2 class="text-base sm:text-xl font-semibold leading-tight text-primary line-clamp-2">
                    Manajemen Testimoni
                    <span class="hidden sm:inline"> Pelanggan</span>
                </h2>
                <button
                    @click="openCreateModal"
                    class="shrink-0 bg-primary text-background px-3 py-1.5 sm:px-lg sm:py-sm rounded-lg font-bold text-xs sm:text-sm shadow-[0_4px_14px_0_rgba(251,191,36,0.39)] hover:bg-white transition-all flex items-center gap-1.5 sm:gap-2"
                >
                    <span class="material-symbols-outlined text-sm sm:text-lg">add_circle</span>
                    <span class="hidden sm:inline">Tambah Testimoni</span>
                    <span class="sm:hidden">Tambah</span>
                </button>
            </div>
        </template>

        <div class="py-6 sm:py-12 min-h-screen text-on-surface">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Flash Alert -->
                <div v-if="$page.props.flash?.success" class="mb-lg bg-green-500/10 border border-green-500/20 text-green-400 px-lg py-md rounded-lg font-bold text-sm">
                    {{ $page.props.flash.success }}
                </div>

                <!-- Empty State -->
                <div v-if="testimonials.length === 0" class="bg-surface border border-border-subtle rounded-xl p-xl text-center shadow-xl">
                    <span class="material-symbols-outlined text-text-secondary text-5xl mb-sm">chat_bubble</span>
                    <p class="text-text-secondary text-lg mt-md">Belum ada testimoni. Tambahkan yang pertama!</p>
                </div>

                <!-- Testimonials Grid -->
                <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-lg">
                    <div
                        v-for="testimonial in testimonials"
                        :key="testimonial.id"
                        class="bg-surface border border-border-subtle rounded-xl p-lg shadow-lg flex flex-col justify-between gap-md transition-all hover:border-primary/30 hover:shadow-xl"
                    >
                        <!-- Stars & Visibility Badge -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-1 text-text-accent">
                                <span
                                    v-for="star in 5"
                                    :key="star"
                                    class="material-symbols-outlined text-base"
                                    :style="{ fontVariationSettings: star <= testimonial.rating ? `'FILL' 1` : `'FILL' 0` }"
                                >star</span>
                                <span class="text-xs text-text-secondary ml-1 font-bold">({{ testimonial.rating }})</span>
                            </div>
                            <span
                                class="px-md py-0.5 rounded-full border text-xs font-bold"
                                :class="testimonial.is_visible ? 'bg-green-500/10 text-green-400 border-green-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20'"
                            >
                                {{ testimonial.is_visible ? 'Ditampilkan' : 'Disembunyikan' }}
                            </span>
                        </div>

                        <!-- Review Text -->
                        <p class="italic text-text-secondary text-sm flex-1">"{{ testimonial.review }}"</p>

                        <!-- Author -->
                        <div class="flex items-center gap-md border-t border-border-subtle/50 pt-md">
                            <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center text-primary font-bold text-sm shrink-0">
                                {{ testimonial.avatar_text || testimonial.name.substring(0, 2).toUpperCase() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-sm text-on-surface truncate">{{ testimonial.name }}</p>
                                <p class="text-xs text-text-secondary truncate">{{ testimonial.role }}</p>
                            </div>
                            <!-- Actions -->
                            <div class="flex items-center gap-sm shrink-0">
                                <button
                                    @click="openEditModal(testimonial)"
                                    class="p-1.5 rounded hover:bg-surface-variant text-primary transition-colors"
                                    title="Edit Testimoni"
                                >
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <button
                                    @click="deleteTestimonial(testimonial.id)"
                                    class="p-1.5 rounded hover:bg-surface-variant text-error transition-colors"
                                    title="Hapus Testimoni"
                                >
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add / Edit Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-md">
            <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="closeModal"></div>

            <div class="relative w-full max-w-lg transform rounded-xl bg-surface border border-border-subtle p-lg shadow-2xl z-10 text-on-surface max-h-[90vh] overflow-y-auto">
                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b border-border-subtle pb-md mb-md">
                    <h3 class="font-h3 text-h3 text-primary flex items-center gap-sm">
                        <span class="material-symbols-outlined">{{ isEditing ? 'edit' : 'add_circle' }}</span>
                        {{ isEditing ? 'Edit Testimoni' : 'Tambah Testimoni Baru' }}
                    </h3>
                    <button @click="closeModal" class="text-text-secondary hover:text-white transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="flex flex-col gap-md">
                    <!-- Nama -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="t_name">Nama Pelanggan</label>
                        <input
                            type="text"
                            id="t_name"
                            v-model="form.name"
                            placeholder="Contoh: Ibu Sari"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.name" class="text-error text-xs font-bold">{{ form.errors.name }}</span>
                    </div>

                    <!-- Role / Event -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="t_role">Jenis Acara / Peran</label>
                        <input
                            type="text"
                            id="t_role"
                            v-model="form.role"
                            placeholder="Contoh: Pernikahan Adat Jawa"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.role" class="text-error text-xs font-bold">{{ form.errors.role }}</span>
                    </div>

                    <!-- Rating -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="t_rating">Rating Bintang (1.0 - 5.0)</label>
                        <input
                            type="number"
                            id="t_rating"
                            v-model="form.rating"
                            step="0.5"
                            min="1"
                            max="5"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.rating" class="text-error text-xs font-bold">{{ form.errors.rating }}</span>
                    </div>

                    <!-- Inisial Avatar -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="t_avatar">Inisial Avatar (opsional, maks 2 karakter)</label>
                        <input
                            type="text"
                            id="t_avatar"
                            v-model="form.avatar_text"
                            maxlength="2"
                            placeholder="Contoh: IS (otomatis jika dikosongkan)"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.avatar_text" class="text-error text-xs font-bold">{{ form.errors.avatar_text }}</span>
                    </div>

                    <!-- Review -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="t_review">Teks Ulasan</label>
                        <textarea
                            id="t_review"
                            v-model="form.review"
                            rows="4"
                            placeholder="Tulis ulasan pelanggan di sini..."
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors resize-none"
                        ></textarea>
                        <span v-if="form.errors.review" class="text-error text-xs font-bold">{{ form.errors.review }}</span>
                    </div>

                    <!-- Visibility -->
                    <div class="flex items-center gap-md bg-surface-variant border border-border-subtle/50 p-md rounded-lg">
                        <label class="font-bold text-xs flex-1 cursor-pointer" for="t_visible">Status Tampil di Halaman Utama</label>
                        <select
                            id="t_visible"
                            v-model="form.is_visible"
                            class="bg-background border border-border-subtle rounded-lg px-md py-1 text-sm focus:outline-none cursor-pointer"
                        >
                            <option :value="true">Ditampilkan</option>
                            <option :value="false">Disembunyikan</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-md justify-end mt-md border-t border-border-subtle pt-md">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-lg py-sm border border-border-subtle text-text-secondary rounded-lg font-bold font-label-sm hover:text-white transition-colors"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="bg-primary text-background px-lg py-sm rounded-lg font-bold font-label-sm shadow-[0_4px_14px_0_rgba(251,191,36,0.39)] hover:bg-white transition duration-200"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Testimoni' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
select {
    color-scheme: dark;
}
</style>
