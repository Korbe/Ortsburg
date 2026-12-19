<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthCard from '../../components/AuthCard.vue';

const props = defineProps({ token: { type: String, required: true }, email: { type: String, default: '' } });

const form = useForm({ token: props.token, email: props.email, password: '', password_confirmation: '' });
const submit = () => form.post('/passwort-zuruecksetzen', { onFinish: () => form.reset('password', 'password_confirmation') });

const input =
    'w-full rounded-lg border-2 border-wood-600/25 bg-parchment-50 px-3.5 py-2.5 outline-none focus:border-forest-500 focus:ring-2 focus:ring-forest-500/25';
</script>

<template>
    <Head title="Neues Passwort" />
    <AuthCard title="Neues Passwort festlegen">
        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label for="email" class="mb-1 block text-sm font-bold text-wood-700">E-Mail</label>
                <input id="email" v-model="form.email" type="email" autocomplete="username" required :class="input" />
                <p v-if="form.errors.email" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors.email }}</p>
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-bold text-wood-700">Neues Passwort</label>
                <input id="password" v-model="form.password" type="password" autocomplete="new-password" required minlength="8" autofocus :class="input" />
                <p class="mt-1 text-xs text-wood-500">Mindestens 8 Zeichen.</p>
                <p v-if="form.errors.password" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors.password }}</p>
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-bold text-wood-700">Neues Passwort wiederholen</label>
                <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" required :class="input" />
            </div>
            <button type="submit" class="btn-forest w-full" :disabled="form.processing">Passwort speichern</button>
        </form>
        <p class="text-center text-sm">
            <Link href="/passwort-vergessen" class="text-wood-500 underline decoration-gold-500 underline-offset-2 hover:text-wood-700">Neuen Link anfordern</Link>
        </p>
    </AuthCard>
</template>
