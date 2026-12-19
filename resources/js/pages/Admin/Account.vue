<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../layouts/AdminLayout.vue';

const props = defineProps({ account: { type: Object, required: true } });

const profile = useForm({ name: props.account.name, email: props.account.email });
const saveProfile = () => profile.patch('/admin/konto', { preserveScroll: true });

const pw = useForm({ current_password: '', password: '', password_confirmation: '' });
const savePassword = () =>
    pw.put('/admin/konto/passwort', {
        preserveScroll: true,
        onSuccess: () => pw.reset(),
        onError: () => pw.reset('current_password'),
    });

const input =
    'w-full rounded-lg border-2 border-wood-600/25 bg-parchment-50 px-3.5 py-2.5 outline-none focus:border-forest-500 focus:ring-2 focus:ring-forest-500/25';
</script>

<template>
    <Head title="Mein Konto" />
    <AdminLayout>
        <h1 class="font-gothic text-4xl font-extrabold text-wood-700">Mein Konto</h1>
        <p class="mt-1 text-wood-500">Name, E-Mail-Adresse und Passwort für die Anmeldung im Dashboard.</p>

        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            <form class="frame space-y-5 px-6 py-8 sm:px-8" @submit.prevent="saveProfile">
                <h2 class="font-caps text-2xl text-wood-700">Kontodaten</h2>
                <div>
                    <label for="name" class="mb-1 block text-sm font-bold text-wood-700">Name</label>
                    <input id="name" v-model="profile.name" type="text" autocomplete="name" required :class="input" />
                    <p v-if="profile.errors.name" class="mt-1 text-sm font-bold text-wine-500">{{ profile.errors.name }}</p>
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-bold text-wood-700">E-Mail (für die Anmeldung)</label>
                    <input id="email" v-model="profile.email" type="email" autocomplete="username" required :class="input" />
                    <p v-if="profile.errors.email" class="mt-1 text-sm font-bold text-wine-500">{{ profile.errors.email }}</p>
                </div>
                <button type="submit" class="btn-forest" :disabled="profile.processing || !profile.isDirty">Speichern</button>
            </form>

            <form class="frame space-y-5 px-6 py-8 sm:px-8" @submit.prevent="savePassword">
                <h2 class="font-caps text-2xl text-wood-700">Passwort ändern</h2>
                <div>
                    <label for="current_password" class="mb-1 block text-sm font-bold text-wood-700">Aktuelles Passwort</label>
                    <input id="current_password" v-model="pw.current_password" type="password" autocomplete="current-password" required :class="input" />
                    <p v-if="pw.errors.current_password" class="mt-1 text-sm font-bold text-wine-500">{{ pw.errors.current_password }}</p>
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-bold text-wood-700">Neues Passwort</label>
                    <input id="password" v-model="pw.password" type="password" autocomplete="new-password" required minlength="8" :class="input" />
                    <p class="mt-1 text-xs text-wood-500">Mindestens 8 Zeichen.</p>
                    <p v-if="pw.errors.password" class="mt-1 text-sm font-bold text-wine-500">{{ pw.errors.password }}</p>
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-bold text-wood-700">Neues Passwort wiederholen</label>
                    <input id="password_confirmation" v-model="pw.password_confirmation" type="password" autocomplete="new-password" required :class="input" />
                </div>
                <button type="submit" class="btn-forest" :disabled="pw.processing">Passwort ändern</button>
                <p class="text-xs text-wood-500">Nach dem Ändern werden alle anderen Geräte automatisch abgemeldet.</p>
            </form>
        </div>
    </AdminLayout>
</template>
