<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import logoPath from '../../images/silver-sails-logo-big-airship-version.png';
    import { onMounted } from 'vue';

    onMounted(() => {
        console.log('Welcome to vue!');
    });
</script>

<template>
    <Head title="Login" />
    <main class="flex min-h-screen flex-col items-center">
        <img :src="logoPath" class="h-auto w-100 max-w-full" />
        <button type="submit" class="rounded-md bg-blue-400 px-2 py-1 hover:bg-blue-500">
            Click me!
        </button>
    </main>
</template>
