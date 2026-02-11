<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const products = computed(() => page.props.products ?? []);

const form = useForm({
    id: null,
    name: '',
    price: '',
    description: '',
});

// Reset the form fields
const resetForm = () => {
    form.reset();
};

// Submit the form for creating or editing a product
const submit = () => {
    if (form.id) {
        // Edit existing product
        form.put(`/dashboard/products/${form.id}`, {
            onSuccess: () => {
                resetForm();
            },
        });
    } else {
        // Create new product
        form.post('/dashboard/products', {
            onSuccess: () => {
                resetForm();
            },
        });
    }
};

// Set the form fields for editing a product
const editProduct = (product) => {
    form.id = product.id;
    form.name = product.name;
    form.price = product.price;
    form.description = product.description;
};

// Delete a product
const deleteProduct = (productId) => {
    if (confirm('Are you sure you want to delete this product?')) {
        form.delete(`/dashboard/products/${productId}`, {
            onSuccess: () => {
                // Optionally update the products list after deletion
            },
        });
    }
};
</script>
<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">

                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-gray-800 font-semibold">
                        Logged in as:
                    </p>
                    <p>
                        {{ page.props.auth.user.name }}
                        ({{ page.props.auth.user.email }})
                    </p>
                </div>

                <!-- Create or Edit product -->
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-bold mb-4">{{ form.id ? 'Edit Product' : 'Add Product' }}</h3>

                    <form @submit.prevent="submit" class="space-y-4">
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="Product Name"
                            class="w-full border rounded p-2"
                        />

                        <input
                            v-model="form.price"
                            type="number"
                            placeholder="Price"
                            class="w-full border rounded p-2"
                        />

                        <textarea
                            v-model="form.description"
                            placeholder="Description"
                            class="w-full border rounded p-2"
                        ></textarea>

                        <button
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
                        >
                            {{ form.id ? 'Update Product' : 'Save Product' }}
                        </button>
                    </form>
                </div>

                <!-- DISPLAY PRODUCTS -->
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-bold mb-4">Product List</h3>

                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Name</th>
                                <th class="border p-2">Price</th>
                                <th class="border p-2">Description</th>
                                <th class="border p-2">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-if="products.length === 0">
                                <td colspan="4" class="p-4 text-center text-gray-500">
                                    No products yet
                                </td>
                            </tr>

                            <tr v-for="product in products" :key="product.id">
                                <td class="border p-2">{{ product.name }}</td>
                                <td class="border p-2">₱{{ product.price }}</td>
                                <td class="border p-2">{{ product.description }}</td>
                                <td class="border p-2">
                                    <button @click="editProduct(product)" class="text-blue-600 hover:underline">
                                        Edit
                                    </button>
                                    <button @click="deleteProduct(product.id)" class="text-red-600 hover:underline ml-2">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
