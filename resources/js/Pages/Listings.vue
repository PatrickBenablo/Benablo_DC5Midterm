<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    listings: Object,
});

const propertyTypes = ['all', 'dormitory', 'apartment', 'studio', 'house', 'condominium'];
const selectedType = ref('all');
const searchQuery = ref('');

const filteredListings = computed(() => {
    if (!props.listings.data) return [];

    return props.listings.data.filter(listing => {
        const matchesType = selectedType.value === 'all' || listing.property_type === selectedType.value;
        const matchesSearch = listing.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                             listing.city.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                             listing.address.toLowerCase().includes(searchQuery.value.toLowerCase());
        return matchesType && matchesSearch;
    });
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(price);
};

const getPropertyIcon = (type) => {
    const icons = {
        dormitory: '🏠',
        apartment: '🏢',
        studio: '📍',
        house: '🏡',
        condominium: '🏬',
    };
    return icons[type] || '🏠';
};

const getTypeLabel = (type) => {
    const labels = {
        dormitory: 'Dormitory',
        apartment: 'Apartment',
        studio: 'Studio',
        house: 'House',
        condominium: 'Condominium',
    };
    return labels[type] || type;
};
</script>

<template>
    <Head title="Browse Listings - Benablo Rentals" />

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Header -->
        <header class="bg-white shadow-sm dark:bg-gray-800">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Browse Listings</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ listings.total || 0 }} rental listings available
                        </p>
                    </div>
                    <Link :href="route('welcome')" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        ← Back to Home
                    </Link>
                </div>
            </div>
        </header>

        <!-- Filters -->
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search by title, city, or address..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    />
                </div>
            </div>

            <!-- Property Type Tabs -->
            <div class="mb-6 flex flex-wrap gap-2">
                <button
                    v-for="type in propertyTypes"
                    :key="type"
                    @click="selectedType = type"
                    :class="[
                        'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                        selectedType === type
                            ? 'bg-indigo-600 text-white'
                            : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700'
                    ]"
                >
                    {{ type === 'all' ? 'All Types' : getTypeLabel(type) }}
                </button>
            </div>

            <!-- Listings Grid -->
            <div v-if="filteredListings.length > 0" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="listing in filteredListings"
                    :key="listing.id"
                    :href="route('listings.show', listing.id)"
                    class="group overflow-hidden rounded-xl bg-white shadow-sm transition-all hover:shadow-md dark:bg-gray-800"
                >
                    <!-- Image -->
                    <div class="aspect-video w-full overflow-hidden bg-gray-200 dark:bg-gray-700">
                        <img
                            v-if="listing.image_url"
                            :src="listing.image_url"
                            :alt="listing.title"
                            class="h-full w-full object-cover transition-transform group-hover:scale-105"
                        />
                        <div v-else class="flex h-full items-center justify-center">
                            <span class="text-4xl">{{ getPropertyIcon(listing.property_type) }}</span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-5">
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-xs font-medium text-indigo-600 dark:text-indigo-400">
                                {{ getTypeLabel(listing.property_type) }}
                            </span>
                            <span
                                v-if="listing.is_available"
                                class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200"
                            >
                                Available
                            </span>
                        </div>

                        <h3 class="mb-1 text-lg font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600">
                            {{ listing.title }}
                        </h3>

                        <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">
                            📍 {{ listing.city }} - {{ listing.address }}
                        </p>

                        <div class="mb-3 flex gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <span>🛏️ {{ listing.bedrooms }} bed</span>
                            <span>🛁 {{ listing.bathrooms }} bath</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ formatPrice(listing.rent_price) }}
                                <span class="text-sm font-normal text-gray-500">/month</span>
                            </span>
                        </div>
                    </div>
                </Link>
            </div>

            <!-- Empty State -->
            <div v-else class="py-12 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                    <span class="text-3xl">🔍</span>
                </div>
                <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No listings found</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Try adjusting your search or filter criteria
                </p>
            </div>

            <!-- Pagination -->
            <div v-if="listings.last_page > 1" class="mt-8 flex justify-center items-center gap-2">
                <Link
                    v-if="listings.prev_page_url"
                    :href="listings.prev_page_url"
                    class="rounded-lg px-4 py-2 text-sm font-medium bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    ← Previous
                </Link>
                <span v-else class="rounded-lg px-4 py-2 text-sm font-medium opacity-50 bg-white text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    ← Previous
                </span>

                <span class="text-sm text-gray-600 dark:text-gray-400">
                    Page {{ listings.current_page }} of {{ listings.last_page }}
                </span>

                <Link
                    v-if="listings.next_page_url"
                    :href="listings.next_page_url"
                    class="rounded-lg px-4 py-2 text-sm font-medium bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Next →
                </Link>
                <span v-else class="rounded-lg px-4 py-2 text-sm font-medium opacity-50 bg-white text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Next →
                </span>
            </div>
        </div>
    </div>
</template>

