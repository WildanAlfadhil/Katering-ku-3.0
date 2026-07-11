<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button
        :type="type"
        class="inline-flex items-center rounded-lg border border-border-subtle bg-surface px-4 py-2 text-xs font-bold uppercase tracking-widest text-on-surface shadow-sm transition duration-150 ease-in-out hover:bg-surface-variant focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-25 focus:ring-offset-background"
    >
        <slot />
    </button>
</template>
