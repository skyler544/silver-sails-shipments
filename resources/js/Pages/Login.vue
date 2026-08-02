<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import logoPath from '../../images/silver-sails-logo-big-airship-version.png';

    const form = useForm({
        username: '',
        password: '',
    });

    const submit = () => {
        form.post('/login');
    };
</script>

<template>
    <Head title="Login" />
    <main class="flex min-h-screen flex-col items-center">
        <img :src="logoPath" class="h-auto w-100 max-w-full" />
        <form
            class="login-form rounded-sm bg-blue-100 px-2 py-2"
            method="post"
            @submit.prevent="submit"
        >
            <div class="px-2 py-2">
                <label class="text-primary-text block" for="username" autocomplete="username">
                    Username
                </label>
                <input id="username" v-model="form.username" required class="rounded-md bg-white" />
            </div>

            <div class="px-2 py-2">
                <label
                    class="text-primary-text block"
                    for="password"
                    autocomplete="current-password"
                >
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    v-model="form.password"
                    required
                    class="rounded-md bg-white"
                />
            </div>
            <div class="flex flex-col px-2 py-2">
                <button type="reset" class="rounded-md bg-gray-100 px-2 py-1 hover:bg-gray-200">
                    Cancel
                </button>
                <button type="submit" class="rounded-md bg-blue-400 px-2 py-1 hover:bg-blue-500">
                    Submit
                </button>
            </div>
        </form>
    </main>
</template>
