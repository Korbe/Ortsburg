<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AuthCard from '../../components/AuthCard.vue';

const page = usePage();
const form = useForm({ email: '' });
const submit = () => form.post('/passwort-vergessen');
</script>

<template>
    <Head title="Passwort vergessen" />
    <AuthCard title="Passwort vergessen">
        <p v-if="page.flash?.status" class="rounded-lg bg-forest-600/10 px-4 py-3 text-sm font-bold text-forest-700" role="status">
            ✓ {{ page.flash.status }}
        </p>
        <template v-else>
            <p class="text-center text-wood-700">
                Gib die E-Mail-Adresse deines Kontos ein. Wir schicken dir einen Link, mit dem du ein neues Passwort festlegen kannst.
            </p>
            <form class="space-y-5" @submit.prevent="submit">
                <div>
                    <label for="email" class="mb-1 block text-sm font-bold text-wood-700">E-Mail</label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        autocomplete="username"
                        required
                        autofocus
                        class="w-full rounded-lg border-2 border-wood-600/25 bg-parchment-50 px-3.5 py-2.5 outline-none focus:border-forest-500 focus:ring-2 focus:ring-forest-500/25"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors.email }}</p>
                </div>
                <button type="submit" class="btn-forest w-full" :disabled="form.processing">Link zuschicken</button>
            </form>
        </template>
        <p class="text-center text-sm">
            <Link href="/login" class="text-wood-500 underline decoration-gold-500 underline-offset-2 hover:text-wood-700">← Zurück zur Anmeldung</Link>
        </p>
    </AuthCard>
</template>
