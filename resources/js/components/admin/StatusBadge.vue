<script setup>
defineProps({ status: { type: String, required: true }, label: String });

const styles = {
    pending: 'bg-gold-400/25 text-gold-600 ring-gold-500/40',
    confirmed: 'bg-forest-500/15 text-forest-700 ring-forest-500/40',
    declined: 'bg-wine-500/10 text-wine-600 ring-wine-500/30',
    cancelled: 'bg-wood-600/10 text-wood-600 ring-wood-600/25',
};
</script>

<template>
    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold tracking-wide uppercase ring-1" :class="styles[status]">
        <span class="size-1.5 rounded-full bg-current" />
        {{ label }}
    </span>
</template>
