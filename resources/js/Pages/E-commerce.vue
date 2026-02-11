<template>
    <div class="min-h-screen bg-gray-50">

        <!-- HERO SECTION -->
        <section class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white">
            <div class="max-w-7xl mx-auto px-6 py-24 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6">
                    Shop Smarter. Live Better.
                </h1>
                <p class="max-w-2xl mx-auto text-lg md:text-xl mb-8">
                    Discover high-quality products at unbeatable prices. Delivered straight to your door.
                </p>
                <div class="flex justify-center gap-4">
                    <button class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
                        Shop Now
                    </button>
                    <button class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-indigo-600">
                        Learn More
                    </button>
                </div>
            </div>
        </section>

        <!-- FEATURES -->
        <section class="py-16">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8 text-center">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-indigo-600 text-4xl mb-4">🚚</div>
                    <h3 class="font-bold text-lg mb-2">Fast Delivery</h3>
                    <p class="text-gray-600">
                        Get your orders delivered quickly and safely.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-indigo-600 text-4xl mb-4">💳</div>
                    <h3 class="font-bold text-lg mb-2">Secure Payment</h3>
                    <p class="text-gray-600">
                        Your transactions are protected with top-level security.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-indigo-600 text-4xl mb-4">⭐</div>
                    <h3 class="font-bold text-lg mb-2">Best Quality</h3>
                    <p class="text-gray-600">
                        Carefully curated products you can trust.
                    </p>
                </div>
            </div>
        </section>

        <!-- FEATURED PRODUCTS -->
        <section class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="text-3xl font-bold text-center mb-12">
                    Featured Products
                </h2>

                <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
                    <div
                        v-for="n in 4"
                        :key="n"
                        class="border rounded-lg p-4 hover:shadow-lg transition"
                    >
                        <div class="h-40 bg-gray-100 rounded mb-4"></div>
                        <h3 class="font-semibold mb-2">Product Name</h3>
                        <p class="text-gray-600 mb-2">Short product description</p>
                        <p class="font-bold text-indigo-600 mb-3">₱999</p>
                        <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-indigo-600 text-white py-20">
            <div class="max-w-4xl mx-auto text-center px-6">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    Ready to start shopping?
                </h2>
                <p class="mb-8 text-lg">
                    Join thousands of happy customers today.
                </p>
                <button class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                    Get Started
                </button>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-gray-900 text-gray-400 py-6">
            <div class="max-w-7xl mx-auto px-6 text-center">
                © 2026 YourStore. All rights reserved.
            </div>
        </footer>

    </div>
</template>