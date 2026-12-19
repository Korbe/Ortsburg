<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AuthCard from '../../components/AuthCard.vue';

const page = usePage();
const form = useForm({ email: '', password: '', remember: true });
const submit = () => form.post('/login', { onFinish: () => form.reset('password') });

const input =
    'w-full rounded-lg border-2 border-wood-600/25 bg-parchment-50 px-3.5 py-2.5 outline-none focus:border-forest-500 focus:ring-2 focus:ring-forest-500/25';
</script>

<template>
    <Head title="Anmelden" />
    <AuthCard title="Anmeldung fürs Team">
        <p v-if="page.flash?.status" class="rounded-lg bg-forest-600/10 px-4 py-3 text-sm font-bold text-forest-700" role="status">
            ✓ {{ page.flash.status }}
        </p>
        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label for="email" class="mb-1 block text-sm font-bold text-wood-700">E-Mail</label>
                <input id="email" v-model="form.email" type="email" autocomplete="username" required autofocus :class="input" />
                <p v-if="form.errors.email" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors.email }}</p>
            </div>
            <div>
                <div class="mb-1 flex items-baseline justify-between">
                    <label for="password" class="block text-sm font-bold text-wood-700">Passwort</label>
                    <Link href="/passwort-vergessen" class="text-sm text-wood-500 underline decoration-gold-500 underline-offset-2 hover:text-wood-700">Passwort vergessen?</Link>
                </div>
                <input id="password" v-model="form.password" type="password" autocomplete="current-password" required :class="input" />
                <p v-if="form.errors.password" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors.password }}</p>
            </div>
            <label class="flex items-center gap-2 text-sm text-wood-700">
                <input v-model="form.remember" type="checkbox" class="size-4 accent-forest-600" /> Angemeldet bleiben
            </label>
            <button type="submit" class="btn-forest w-full" :disabled="form.processing">Anmelden</button>
        </form>
    </AuthCard>
</template>
