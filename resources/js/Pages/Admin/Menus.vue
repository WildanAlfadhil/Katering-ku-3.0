<script setup>
import { ref } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    menuItems: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

const form = useForm({
    category: 'Lainnya',
    name: '',
    description: '',
    price: '',
    image: null,
    rating: 5.0,
    is_available: true,
});

const handleImageUpload = (e) => {
    form.image = e.target.files[0];
};

const openCreateModal = () => {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.clearErrors();
    isModalOpen.value = true;
};

const openEditModal = (menu) => {
    isEditing.value = true;
    editingId.value = menu.id;
    form.clearErrors();
    form.category = menu.category;
    form.name = menu.name;
    form.description = menu.description;
    form.price = menu.price;
    form.image = null; // Kosongkan file saat edit, gunakan file lama jika tidak diisi
    form.rating = menu.rating;
    form.is_available = menu.is_available;
    isModalOpen.value = true;
};

const submitForm = () => {
    if (isEditing.value) {
        form.transform((data) => ({
            ...data,
            _method: 'patch',
        })).post(route('admin.menus.update', editingId.value), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.menus.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteMenu = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
        form.delete(route('admin.menus.destroy', id));
    }
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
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
    <Head title="Kelola Menu - Kateringku Admin" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-primary">
                    Manajemen Menu Katering
                </h2>
                <Link
                    :href="route('admin.menus.create')"
                    class="bg-primary text-background px-lg py-sm rounded-lg font-bold font-label-sm shadow-[0_4px_14px_0_rgba(251,191,36,0.39)] hover:bg-white transition-all flex items-center gap-sm"
                >
                    <span class="material-symbols-outlined">add_circle</span>
                    Tambah Menu Baru
                </Link>
            </div>
        </template>

        <div class="py-6 sm:py-12 min-h-screen text-on-surface">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Alert Messages -->
                <div v-if="$page.props.flash?.success" class="mb-lg bg-green-500/10 border border-green-500/20 text-green-400 px-lg py-md rounded-lg font-bold text-sm">
                    {{ $page.props.flash.success }}
                </div>

                <!-- Empty State -->
                <div v-if="menuItems.length === 0" class="bg-surface border border-border-subtle rounded-xl p-xl text-center shadow-xl">
                    <span class="material-symbols-outlined text-text-secondary text-5xl mb-sm">restaurant</span>
                    <p class="text-text-secondary text-lg">Belum ada item menu. Tambahkan satu untuk memulai!</p>
                </div>

                <!-- Menus Table -->
                <div v-else class="overflow-hidden bg-surface border border-border-subtle rounded-xl shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-border-subtle/50 bg-surface-container text-text-secondary font-bold uppercase text-xs">
                                    <th class="px-lg py-md">Gambar</th>
                                    <th class="px-lg py-md">Kategori</th>
                                    <th class="px-lg py-md">Nama Menu</th>
                                    <th class="px-lg py-md">Deskripsi</th>
                                    <th class="px-lg py-md">Harga</th>
                                    <th class="px-lg py-md">Rating</th>
                                    <th class="px-lg py-md">Status</th>
                                    <th class="px-lg py-md text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-subtle/30">
                                <tr v-for="menu in menuItems" :key="menu.id" class="hover:bg-surface-variant/30 transition-colors">
                                    <td class="px-lg py-md">
                                        <div class="h-14 w-20 overflow-hidden rounded border border-border-subtle">
                                            <img :src="menu.image_url" :alt="menu.name" class="h-full w-full object-cover" />
                                        </div>
                                    </td>
                                    <td class="px-lg py-md text-text-secondary">{{ menu.category }}</td>
                                    <td class="px-lg py-md font-bold text-text-primary">{{ menu.name }}</td>
                                    <td class="px-lg py-md max-w-xs"><p class="line-clamp-2 text-text-secondary">{{ menu.description }}</p></td>
                                    <td class="px-lg py-md font-bold text-primary">{{ formatPrice(menu.price) }}</td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center gap-1 text-text-accent font-bold">
                                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                                            {{ menu.rating }}
                                        </div>
                                    </td>
                                    <td class="px-lg py-md">
                                        <span
                                            class="px-md py-0.5 rounded-full border text-xs font-bold"
                                            :class="menu.is_available ? 'bg-green-500/10 text-green-400 border-green-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20'"
                                        >
                                            {{ menu.is_available ? 'Tersedia' : 'Habis' }}
                                        </span>
                                    </td>
                                    <td class="px-lg py-md text-right">
                                        <div class="flex items-center justify-end gap-sm">
                                            <button
                                                @click="openEditModal(menu)"
                                                class="p-sm rounded hover:bg-surface-variant text-primary transition-colors flex items-center"
                                                title="Edit"
                                            >
                                                <span class="material-symbols-outlined text-lg">edit</span>
                                            </button>
                                            <button
                                                @click="deleteMenu(menu.id)"
                                                class="p-sm rounded hover:bg-surface-variant text-error transition-colors flex items-center"
                                                title="Hapus"
                                            >
                                                <span class="material-symbols-outlined text-lg">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-md">
            <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="closeModal"></div>
            
            <div class="relative w-full max-w-lg transform rounded-xl bg-surface border border-border-subtle p-lg shadow-2xl z-10 text-on-surface">
                <div class="flex items-center justify-between border-b border-border-subtle pb-md mb-md">
                    <h3 class="font-h3 text-h3 text-primary flex items-center gap-sm">
                        <span class="material-symbols-outlined">{{ isEditing ? 'edit' : 'add_circle' }}</span>
                        {{ isEditing ? 'Edit Menu Katering' : 'Tambah Menu Baru' }}
                    </h3>
                    <button @click="closeModal" class="text-text-secondary hover:text-white transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="flex flex-col gap-md">
                    <!-- Kategori -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="category">Kategori</label>
                        <select
                            id="category"
                            v-model="form.category"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        >
                            <option value="Nasi Arab">Nasi Arab</option>
                            <option value="Nasi Kotak">Nasi Kotak</option>
                            <option value="Nasi Tumpeng">Nasi Tumpeng</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        <span v-if="form.errors.category" class="text-error text-xs font-bold">{{ form.errors.category }}</span>
                    </div>

                    <!-- Nama -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="name">Nama Menu</label>
                        <input
                            type="text"
                            id="name"
                            v-model="form.name"
                            placeholder="Contoh: Nasi Goreng Spesial"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.name" class="text-error text-xs font-bold">{{ form.errors.name }}</span>
                    </div>

                    <!-- Harga -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="price">Harga (Rupiah)</label>
                        <input
                            type="number"
                            id="price"
                            v-model="form.price"
                            placeholder="Contoh: 35000"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.price" class="text-error text-xs font-bold">{{ form.errors.price }}</span>
                    </div>

                    <!-- Unggah Foto -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="image">Unggah Foto / Gambar</label>
                        <div class="relative">
                            <input 
                                id="image" 
                                type="file"
                                accept="image/*"
                                @change="handleImageUpload"
                                class="w-full bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20"
                            />
                        </div>
                        <span v-if="form.errors.image" class="text-error text-xs font-bold">{{ form.errors.image }}</span>
                    </div>

                    <!-- Rating -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="rating">Rating Bintang (1.0 - 5.0)</label>
                        <input
                            type="number"
                            step="0.1"
                            min="1"
                            max="5"
                            id="rating"
                            v-model="form.rating"
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors"
                        />
                        <span v-if="form.errors.rating" class="text-error text-xs font-bold">{{ form.errors.rating }}</span>
                    </div>

                    <!-- Deskripsi -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-bold text-xs" for="description">Deskripsi Menu</label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            placeholder="Tuliskan detail komposisi menu, rasa, dan porsi..."
                            class="bg-surface-variant border border-border-subtle rounded-lg px-md py-sm text-on-surface focus:outline-none focus:border-primary transition-colors resize-none"
                        ></textarea>
                        <span v-if="form.errors.description" class="text-error text-xs font-bold">{{ form.errors.description }}</span>
                    </div>

                    <!-- Status Tersedia -->
                    <div class="flex items-center gap-md bg-surface-variant border border-border-subtle/50 p-md rounded-lg">
                        <label class="font-bold text-xs flex-1 cursor-pointer" for="is_available">Status Ketersediaan Menu</label>
                        <select
                            id="is_available"
                            v-model="form.is_available"
                            class="bg-background border border-border-subtle rounded-lg px-md py-1 text-sm focus:outline-none cursor-pointer"
                        >
                            <option :value="true">Tersedia</option>
                            <option :value="false">Habis / Kosong</option>
                        </select>
                    </div>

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
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Menu' }}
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
