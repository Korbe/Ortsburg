<script setup>
import { formatPrice } from '../lib/format';

defineProps({ items: { type: Array, required: true }, compact: Boolean });
</script>

<template>
    <ul :class="compact ? 'space-y-1.5' : 'space-y-3.5'">
        <li v-for="(item, i) in items" :key="i">
            <div class="flex items-baseline gap-2">
                <span class="font-bold text-wood-900" :class="compact ? 'text-[1.05rem]' : 'text-xl'">
                    {{ item.name }}
                    <span v-if="item.size" class="ml-1 text-sm font-normal text-wood-600 italic">{{ item.size }}</span>
                </span>
                <span class="leader" />
                <span class="font-extrabold whitespace-nowrap text-wood-900 tabular-nums" :class="compact ? 'text-[1.05rem]' : 'text-xl'">
                    {{ formatPrice(item.price) }}
                </span>
            </div>
            <p v-if="item.desc" class="text-[0.95rem] leading-snug text-wood-600 italic" :class="compact ? '' : 'pr-16'">
                {{ item.desc }}
            </p>
        </li>
    </ul>
</template>
