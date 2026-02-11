<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';

defineProps({
    listings: Object,
});

const confirmingDeletion = ref(false);
const listingToDelete = ref(null);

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
        month: 'short',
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

const confirmDelete = (listing) => {
    listingToDelete.value = listing;
    confirmingDeletion.value = true;
};

const deleteListing = () => {
    const form = useForm({});
    form.delete(route('rentals.destroy', listingToDelete.value.id), {
        onSuccess: () => {
            confirmingDeletion.value = false;
            listingToDelete.value = null;
        },
    });
};

const stats = (listings) => {
    if (!listings.data) return { total: 0, available: 0, totalValue: 0 };
    const data = listings.data;
    return {
        total: data.length,
        available: data.filter(l => l.is_available).length,
        totalValue: data.reduce((sum, l) => sum + parseFloat(l.rent_price), 0),
    };
};
</script>

<template>
    <Head title="My Listings - Benablo Rentals" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    My Listings
                </h2>
                <Link
                    :href="route('rentals.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    + New Listing
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Stats -->
                <div v-if="listings.data && listings.data.length > 0" class="mb-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                        <div class="text-sm text-gray-500 dark:text-gray-400">Total Listings</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats(listings).total }}</div>
                    </div>
                    <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                        <div class="text-sm text-gray-500 dark:text-gray-400">Available</div>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ stats(listings).available }}</div>
                    </div>
                    <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                        <div class="text-sm text-gray-500 dark:text-gray-400">Total Monthly Value</div>
                        <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ formatPrice(stats(listings).totalValue) }}</div>
                    </div>
                </div>

                <!-- Listings Grid -->
                <div v-if="listings.data && listings.data.length > 0" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="listing in listings.data"
                        :key="listing.id"
                        class="overflow-hidden rounded-xl bg-white shadow-sm dark:bg-gray-800"
                    >
                        <!-- Image -->
                        <div class="aspect-video w-full bg-gray-200 dark:bg-gray-700">
                            <img
                                v-if="listing.image_url"
                                :src="listing.image_url"
                                :alt="listing.title"
                                class="h-full w-full object-cover"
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
                                    :class="[
                                        'rounded-full px-2 py-0.5 text-xs font-medium',
                                        listing.is_available
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                            : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                                    ]"
                                >
                                    {{ listing.is_available ? 'Available' : 'Rented' }}
                                </span>
                            </div>

                            <h3 class="mb-1 text-lg font-semibold text-gray-900 dark:text-white">
                                {{ listing.title }}
                            </h3>

                            <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">
                                📍 {{ listing.city }}
                            </p>

                            <div class="mb-4 flex gap-4 text-sm text-gray-500 dark:text-gray-400">
                                <span>🛏️ {{ listing.bedrooms }} bed</span>
                                <span>🛁 {{ listing.bathrooms }} bath</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ formatPrice(listing.rent_price) }}/mo
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ formatDate(listing.created_at) }}
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="mt-4 flex gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                                <Link
                                    :href="route('listings.show', listing.id)"
                                    class="flex-1 rounded-lg bg-gray-100 px-3 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                >
                                    View
                                </Link>
                                <button
                                    @click="confirmDelete(listing)"
                                    class="flex-1 rounded-lg bg-red-100 px-3 py-2 text-center text-sm font-medium text-red-700 hover:bg-red-200 dark:bg-red-900/50 dark:text-red-400 dark:hover:bg-red-900"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="rounded-xl bg-white py-12 text-center shadow-sm dark:bg-gray-800">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 dark:bg-indigo-900/30">
                        <span class="text-3xl">🏠</span>
                    </div>
                    <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No listings yet</h3>
                    <p class="mb-6 text-gray-600 dark:text-gray-400">
                        Start by creating your first rental listing
                    </p>
                    <Link
                        :href="route('rentals.create')"
                        class="inline-block rounded-lg bg-indigo-600 px-6 py-2.5 font-medium text-white hover:bg-indigo-700"
                    >
                        Create Your First Listing
                    </Link>
                </div>

                <!-- Pagination -->
                <div v-if="listings.last_page > 1" class="mt-8 flex justify-center">
                    <nav class="flex gap-2">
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

                        <span class="rounded-lg px-4 py-2 text-sm font-medium bg-indigo-600 text-white">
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
                    </nav>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <Modal :show="confirmingDeletion" @close="confirmingDeletion = false">
            <div class="p-6">
                <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">
                    Delete Listing
                </h3>
                <p class="mb-6 text-gray-600 dark:text-gray-400">
                    Are you sure you want to delete "{{ listingToDelete?.title }}"? This action cannot be undone.
                </p>
                <div class="flex justify-end gap-3">
                    <SecondaryButton @click="confirmingDeletion = false">
                        Cancel
                    </SecondaryButton>
                    <DangerButton
                        @click="deleteListing"
                        :class="{ 'opacity-25': false }"
                    >
                        Delete
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>

