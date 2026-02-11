<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="E-commerce" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">
                Contact
            </h2>
        </template>


        <div class="min-h-screen bg-gray-50">
            <section class="py-20 text-center">
                <h1 class="text-4xl font-bold mb-4">
                    Welcome to Our Store
                </h1>
                <p class="text-gray-600">
                    Shop the best products at the best prices.
                </p>
            </section>
        </div>
    </AuthenticatedLayout>
</template>