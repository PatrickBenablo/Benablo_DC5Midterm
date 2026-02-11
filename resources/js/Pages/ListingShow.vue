<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    listing: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(price);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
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

const amenitiesList = computed(() => {
    if (!props.listing.amenities) return [];
    return props.listing.amenities;
});
</script>

<template>
    <Head :title="listing.title + ' - Benablo Rentals'" />

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Header -->
        <header class="bg-white shadow-sm dark:bg-gray-800">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <Link :href="route('listings.index')" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        ← Back to Listings
                    </Link>
                    <span
                        v-if="listing.is_available"
                        class="rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800 dark:bg-green-900 dark:text-green-200"
                    >
                        Available
                    </span>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-3">
                <!-- Left Column - Image and Details -->
                <div class="lg:col-span-2">
                    <!-- Image -->
                    <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm dark:bg-gray-800">
                        <div class="aspect-video w-full bg-gray-200 dark:bg-gray-700">
                            <img
                                v-if="listing.image_url"
                                :src="listing.image_url"
                                :alt="listing.title"
                                class="h-full w-full object-cover"
                            />
                            <div v-else class="flex h-full items-center justify-center">
                                <span class="text-6xl">{{ getPropertyIcon(listing.property_type) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Property Info -->
                    <div class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div class="mb-4 flex items-center gap-4">
                            <span class="text-2xl">{{ getPropertyIcon(listing.property_type) }}</span>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ listing.title }}</h1>
                                <p class="text-gray-600 dark:text-gray-400">
                                    📍 {{ listing.address }}, {{ listing.city }}
                                </p>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="mb-6 flex gap-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ listing.bedrooms }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Bedrooms</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ listing.bathrooms }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Bathrooms</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ getTypeLabel(listing.property_type) }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Type</div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                            <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Description</h2>
                            <p class="whitespace-pre-wrap text-gray-700 dark:text-gray-300">{{ listing.description }}</p>
                        </div>

                        <!-- Amenities -->
                        <div v-if="amenitiesList.length > 0" class="border-t border-gray-200 pt-6 dark:border-gray-700">
                            <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Amenities</h2>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="amenity in amenitiesList"
                                    :key="amenity"
                                    class="rounded-full bg-indigo-100 px-3 py-1 text-sm font-medium text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200"
                                >
                                    {{ amenity }}
                                </span>
                            </div>
                        </div>

                        <!-- Posted Info -->
                        <div class="mt-6 border-t border-gray-200 pt-6 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
                            <p>Posted {{ formatDate(listing.created_at) }}</p>
                            <p v-if="listing.user">
                                By: {{ listing.user.name }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Pricing and Contact -->
                <div class="lg:col-span-1">
                    <!-- Price Card -->
                    <div class="sticky top-6 rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div class="mb-6 text-center">
                            <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ formatPrice(listing.rent_price) }}
                            </div>
                            <div class="text-gray-500 dark:text-gray-400">per month</div>
                        </div>

                        <!-- Contact Info -->
                        <div class="mb-6 space-y-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white">Contact</h3>

                            <div class="flex items-center gap-3">
                                <span class="text-gray-400">📧</span>
                                <a
                                    :href="'mailto:' + listing.contact_email"
                                    class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400"
                                >
                                    {{ listing.contact_email }}
                                </a>
                            </div>

                            <div v-if="listing.contact_phone" class="flex items-center gap-3">
                                <span class="text-gray-400">📞</span>
                                <a
                                    :href="'tel:' + listing.contact_phone"
                                    class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400"
                                >
                                    {{ listing.contact_phone }}
                                </a>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="space-y-3">
                            <a
                                :href="'mailto:' + listing.contact_email + '?subject=Inquiry about ' + listing.title"
                                class="block w-full rounded-lg bg-indigo-600 px-4 py-3 text-center font-medium text-white hover:bg-indigo-700"
                            >
                                Send Email
                            </a>

                            <Link
                                :href="route('listings.index')"
                                class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-center font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                Browse More
                            </Link>
                        </div>

                        <!-- Safety Tips -->
                        <div class="mt-6 rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
                            <h4 class="mb-2 font-medium text-yellow-800 dark:text-yellow-200">Safety Tips</h4>
                            <ul class="list-disc space-y-1 text-sm text-yellow-700 dark:text-yellow-300">
                                <li>Meet in a public place</li>
                                <li>Inspect the property thoroughly</li>
                                <li>Never send money before seeing it</li>
                                <li>Verify the landlord's identity</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

