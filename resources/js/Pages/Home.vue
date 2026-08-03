<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import logoPath from '../../images/silver-sails-logo-big-airship-version.png';

    const appName = 'Silver Sails Shipments';
</script>

<template>
    <Head title="Login" />
    <main class="flex min-h-screen flex-col items-center">
        <img :src="logoPath" class="h-auto w-100 max-w-full" />
        <h1>{{ appName }}</h1>
    </main>
</template>
