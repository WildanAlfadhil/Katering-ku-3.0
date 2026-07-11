<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="rounded-lg border-border-subtle bg-surface text-on-surface shadow-sm focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
        v-model="model"
        ref="input"
    />
</template>
