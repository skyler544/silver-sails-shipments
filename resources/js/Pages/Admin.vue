<script setup lang="ts">
    import { Head, router } from '@inertiajs/vue3';
    import logoPath from '../../images/silver-sails-logo-big-airship-version.png';

    const appName = 'ADMIN AREA';

    const logout = () => {
        router.post('/admin/logout');
    };
</script>

<template>
    <Head title="Admin" />
    <main class="flex min-h-screen flex-col items-center">
        <img :src="logoPath" class="h-auto w-100 max-w-full" />
        <h1>{{ appName }}</h1>
        <form
            class="w-100 max-w-full rounded-sm bg-blue-100 px-2 py-2"
            method="post"
            @submit.prevent="logout"
        >
            <div class="flex flex-col px-2 py-2">
                <button type="submit" class="rounded-md bg-blue-400 px-2 py-1 hover:bg-blue-500">
                    Logout
                </button>
            </div>
        </form>
    </main>
</template>
