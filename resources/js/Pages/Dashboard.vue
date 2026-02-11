<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(price);
};
</script>

<template>
    <Head title="Dashboard - Benablo Rentals" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
                <!-- Welcome Message -->
                <div class="p-6 text-white rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600">
                    <h3 class="mb-2 text-xl font-semibold">Welcome back, {{ $page.props.auth.user.name }}!</h3>
                    <p class="text-indigo-100">Manage your rental listings and find your next tenant.</p>
                </div>

                <!-- Quick Actions -->
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <Link
                        :href="route('rentals.create')"
                        class="p-6 transition-all bg-white rounded-lg shadow-sm group hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-lg dark:bg-indigo-900/30">
                                <span class="text-2xl">➕</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600">
                                    Create Listing
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Add a new rental property
                                </p>
                            </div>
                        </div>
                    </Link>

                    <Link
                        :href="route('my-listings')"
                        class="p-6 transition-all bg-white rounded-lg shadow-sm group hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-lg dark:bg-green-900/30">
                                <span class="text-2xl">📋</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-green-600">
                                    My Listings
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    View and manage your properties
                                </p>
                            </div>
                        </div>
                    </Link>

                    <Link
                        :href="route('listings.index')"
                        class="p-6 transition-all bg-white rounded-lg shadow-sm group hover:shadow-md dark:bg-gray-800"
                    >
                        <div class="flex items-center gap-4">
                            <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                                <span class="text-2xl">🔍</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-blue-600">
                                    Browse Listings
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Find available rentals
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Stats Cards -->
                <div v-if="stats" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-indigo-100 rounded-lg dark:bg-indigo-900/30">
                                <span class="text-xl">🏠</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.total_listings }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Total Listings</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-lg dark:bg-green-900/30">
                                <span class="text-xl">✅</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ stats.available_listings }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Available</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-yellow-100 rounded-lg dark:bg-yellow-900/30">
                                <span class="text-xl">💰</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ formatPrice(stats.total_value) }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Monthly Value</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-purple-100 rounded-lg dark:bg-purple-900/30">
                                <span class="text-xl">👁️</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ stats.total_views || 0 }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Total Views</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                    <div v-if="stats && stats.recent_listings && stats.recent_listings.length > 0" class="space-y-3">
                        <div
                            v-for="listing in stats.recent_listings"
                            :key="listing.id"
                            class="flex items-center justify-between p-3 border border-gray-200 rounded-lg dark:border-gray-700"
                        >
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-8 h-8 bg-gray-100 rounded-lg dark:bg-gray-700">
                                    <span class="text-sm">🏠</span>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">{{ listing.title }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        Created {{ new Date(listing.created_at).toLocaleDateString() }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-indigo-600 dark:text-indigo-400">{{ formatPrice(listing.rent_price) }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ listing.city }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-8 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full dark:bg-gray-700">
                                <span class="text-2xl">📝</span>
                            </div>
                        </div>
                        <h4 class="mb-2 font-medium text-gray-900 dark:text-white">No listings yet</h4>
                        <p class="mb-4 text-gray-600 dark:text-gray-400">
                            Create your first rental listing to get started
                        </p>
                        <Link
                            :href="route('rentals.create')"
                            class="inline-block px-4 py-2 font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700"
                        >
                            Create Listing
                        </Link>
                    </div>
                </div>

                <!-- Tips Section -->
                <div class="p-6 rounded-lg bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">💡 Tips for Success</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex gap-3">
                            <span class="text-2xl">📸</span>
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-white">Add Photos</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">High-quality images attract more tenants</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="text-2xl">💰</span>
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-white">Competitive Pricing</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Research similar properties in your area</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="text-2xl">📝</span>
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-white">Detailed Descriptions</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Include amenities and neighborhood info</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="text-2xl">⚡</span>
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-white">Respond Quickly</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Answer inquiries within 24 hours</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

