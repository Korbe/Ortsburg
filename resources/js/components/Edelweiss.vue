<script setup>
const petals = Array.from({ length: 9 }, (_, i) => (360 / 9) * i);
</script>

<template>
    <svg viewBox="-50 -50 100 100" aria-hidden="true" class="drop-shadow-[0_2px_2px_rgba(40,20,5,0.35)]">
        <g>
            <path
                v-for="(deg, i) in petals"
                :key="i"
                :transform="`rotate(${deg})`"
                d="M0 -6 C 7 -14, 9 -30, 0 -44 C -9 -30, -7 -14, 0 -6 Z"
                fill="#fbf7ee"
                stroke="#b9ad97"
                stroke-width="1.4"
            />
            <path
                v-for="(deg, i) in petals"
                :key="'v' + i"
                :transform="`rotate(${deg})`"
                d="M0 -10 L0 -36"
                stroke="#d8cfbf"
                stroke-width="1"
            />
        </g>
        <circle r="11" fill="#d9a72f" />
        <circle v-for="(deg, i) in [0, 72, 144, 216, 288]" :key="'c' + i" r="4.2" :cx="Math.cos((deg * Math.PI) / 180) * 5.5" :cy="Math.sin((deg * Math.PI) / 180) * 5.5" fill="#f0c84a" stroke="#a8791c" stroke-width="0.8" />
        <circle r="3.4" fill="#f6d667" stroke="#a8791c" stroke-width="0.8" />
    </svg>
</template>
