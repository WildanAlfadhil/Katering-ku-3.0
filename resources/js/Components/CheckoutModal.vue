<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    isOpen: Boolean,
    cart: Array,
});

const emit = defineEmits(['close', 'success']);

const customerName = ref('');
const customerPhone = ref('');
const customerAddress = ref('');
const deliveryDate = ref('');
const notes = ref('');

const errors = ref({});
const isLoading = ref(false);

const getTodayDateString = () => {
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
};

const submitOrder = async () => {
    errors.value = {};
    
    // Client-side basic validation
    if (!customerName.value) errors.value.customer_name = ['Nama lengkap wajib diisi'];
    if (!customerPhone.value) errors.value.customer_phone = ['Nomor HP/WhatsApp wajib diisi'];
    if (!customerAddress.value) errors.value.customer_address = ['Alamat pengiriman wajib diisi'];
    if (!deliveryDate.value) errors.value.delivery_date = ['Tanggal pengiriman wajib diisi'];
    
    if (Object.keys(errors.value).length > 0) return;

    isLoading.value = true;
    
    try {
        const payload = {
            customer_name: customerName.value,
            customer_phone: customerPhone.value,
            customer_address: customerAddress.value,
            delivery_date: deliveryDate.value,
            notes: notes.value,
            items: props.cart.map(item => ({
                id: item.id,
                quantity: item.quantity
            }))
        };

        const response = await axios.post(route('orders.store'), payload);
        
        if (response.data.success) {
            // Trigger parent success handler
            emit('success');
            
            // Redirect to WhatsApp
            if (response.data.whatsapp_url) {
                window.open(response.data.whatsapp_url, '_blank');
            }
            
            // Reset form
            customerName.value = '';
            customerPhone.value = '';
            customerAddress.value = '';
            deliveryDate.value = '';
            notes.value = '';
        } else {
            alert(response.data.message || 'Gagal mengirim pesanan');
        }
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
        } else {
            alert(error.response?.data?.message || 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
    <div
        v-if="isOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-md overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <!-- Backdrop -->
        <div
            class="fixed inset-0 bg-black/75 backdrop-blur-sm transition-opacity duration-300"
            @click="emit('close')"
        ></div>

        <!-- Modal panel -->
        <div class="relative w-full max-w-lg transform rounded-xl bg-surface border border-border-subtle p-lg shadow-2xl transition-all z-10 text-on-surface flex flex-col gap-md">
            <div class="flex items-center justify-between border-b border-border-subtle pb-md">
                <h3 class="font-h3 text-h3 text-primary flex items-center gap-sm">
                    <span class="material-symbols-outlined">assignment_turned_in</span>
                    Form Pemesanan
                </h3>
                <button
                    @click="emit('close')"
                    class="text-text-secondary hover:text-white transition-colors"
                >
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form @submit.prevent="submitOrder" class="flex flex-col gap-5">
                <!-- Nama -->
                <div class="flex flex-col gap-1.5">
                    <label class="block text-sm font-bold text-text-secondary" for="customer_name">Nama Penerima</label>
                    <input
                        type="text"
                        id="customer_name"
                        v-model="customerName"
                        placeholder="Contoh: Ibu Budi"
                        class="rounded-lg border-border-subtle bg-surface text-on-surface shadow-sm focus:border-primary focus:ring-1 focus:ring-primary transition-colors w-full px-3 py-2"
                        :disabled="isLoading"
                    />
                    <span v-if="errors.customer_name" class="text-error text-xs font-bold">{{ errors.customer_name[0] }}</span>
                </div>

                <!-- WhatsApp / No HP -->
                <div class="flex flex-col gap-1.5">
                    <label class="block text-sm font-bold text-text-secondary" for="customer_phone">No. WhatsApp / HP</label>
                    <input
                        type="tel"
                        id="customer_phone"
                        v-model="customerPhone"
                        placeholder="Contoh: 081234567890"
                        class="rounded-lg border-border-subtle bg-surface text-on-surface shadow-sm focus:border-primary focus:ring-1 focus:ring-primary transition-colors w-full px-3 py-2"
                        :disabled="isLoading"
                    />
                    <span v-if="errors.customer_phone" class="text-error text-xs font-bold">{{ errors.customer_phone[0] }}</span>
                </div>

                <!-- Tanggal Pengiriman -->
                <div class="flex flex-col gap-1.5">
                    <label class="block text-sm font-bold text-text-secondary" for="delivery_date">Tanggal Pengiriman</label>
                    <input
                        type="date"
                        id="delivery_date"
                        v-model="deliveryDate"
                        :min="getTodayDateString()"
                        class="rounded-lg border-border-subtle bg-surface text-on-surface shadow-sm focus:border-primary focus:ring-1 focus:ring-primary transition-colors w-full px-3 py-2"
                        :disabled="isLoading"
                    />
                    <span v-if="errors.delivery_date" class="text-error text-xs font-bold">{{ errors.delivery_date[0] }}</span>
                </div>

                <!-- Alamat Lengkap -->
                <div class="flex flex-col gap-1.5">
                    <label class="block text-sm font-bold text-text-secondary" for="customer_address">Alamat Pengiriman Lengkap</label>
                    <textarea
                        id="customer_address"
                        v-model="customerAddress"
                        rows="3"
                        placeholder="Tuliskan alamat lengkap beserta patokan rumah..."
                        class="rounded-lg border-border-subtle bg-surface text-on-surface shadow-sm focus:border-primary focus:ring-1 focus:ring-primary transition-colors w-full px-3 py-2 resize-none"
                        :disabled="isLoading"
                    ></textarea>
                    <span v-if="errors.customer_address" class="text-error text-xs font-bold">{{ errors.customer_address[0] }}</span>
                </div>

                <!-- Catatan Tambahan -->
                <div class="flex flex-col gap-1.5">
                    <label class="block text-sm font-bold text-text-secondary" for="notes">Catatan Tambahan <span class="text-text-secondary/50 font-normal">(Opsional)</span></label>
                    <textarea
                        id="notes"
                        v-model="notes"
                        rows="2"
                        placeholder="Contoh: Nasi Tumpeng dikurangi pedasnya, level sedang saja..."
                        class="rounded-lg border-border-subtle bg-surface text-on-surface shadow-sm focus:border-primary focus:ring-1 focus:ring-primary transition-colors w-full px-3 py-2 resize-none"
                        :disabled="isLoading"
                    ></textarea>
                    <span v-if="errors.notes" class="text-error text-xs font-bold">{{ errors.notes[0] }}</span>
                </div>

                <div class="flex gap-md justify-end mt-md border-t border-border-subtle pt-md">
                    <button
                        type="button"
                        @click="emit('close')"
                        class="px-lg py-sm border border-border-subtle text-text-secondary rounded-lg font-bold font-label-sm hover:text-white transition-colors"
                        :disabled="isLoading"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="bg-emerald-600 text-white px-lg py-sm rounded-lg font-bold font-label-sm shadow-[0_4px_14px_0_rgba(16,185,129,0.3)] hover:bg-emerald-500 transition duration-200 flex items-center gap-sm disabled:opacity-50"
                        :disabled="isLoading"
                    >
                        <span v-if="isLoading" class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full"></span>
                        <span v-else class="material-symbols-outlined text-sm">chat</span>
                        {{ isLoading ? 'Memproses...' : 'Kirim Pesanan' }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</template>
