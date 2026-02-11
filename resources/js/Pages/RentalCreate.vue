<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    title: '',
    description: '',
    property_type: '',
    address: '',
    city: '',
    rent_price: '',
    bedrooms: 1,
    bathrooms: 1,
    amenities: [],
    contact_email: '',
    contact_phone: '',
    image_url: '',
});

const propertyTypes = [
    { value: 'dormitory', label: 'Dormitory' },
    { value: 'apartment', label: 'Apartment' },
    { value: 'studio', label: 'Studio' },
    { value: 'house', label: 'House' },
    { value: 'condominium', label: 'Condominium' },
];

const bedroomOptions = [0, 1, 2, 3, 4, 5];
const bathroomOptions = [1, 1.5, 2, 2.5, 3, 3.5, 4];

const amenityOptions = [
    'WiFi',
    'Air Conditioning',
    'Heating',
    'Furnished',
    'Kitchen',
    'Laundry',
    'Parking',
    'Security',
    'Gym',
    'Pool',
    'Balcony',
    'Pet Friendly',
    'Study Room',
    'Common Area',
    'CCTV',
];

const amenityInput = ref('');

const addAmenity = () => {
    if (amenityInput.value.trim() && !form.amenities.includes(amenityInput.value.trim())) {
        form.amenities.push(amenityInput.value.trim());
        amenityInput.value = '';
    }
};

const removeAmenity = (index) => {
    form.amenities.splice(index, 1);
};

const submit = () => {
    form.post(route('rentals.store'), {
        onFinish: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <Head title="Create Listing - Benablo Rentals" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Create New Listing
                </h2>
                <Link
                    :href="route('my-listings')"
                    class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400"
                >
                    View My Listings →
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <form @submit.prevent="submit" class="p-6">
                        <!-- Basic Information -->
                        <div class="mb-8">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
                                Basic Information
                            </h3>

                            <div class="grid gap-6 sm:grid-cols-2">
                                <!-- Title -->
                                <div class="sm:col-span-2">
                                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Title <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="title"
                                        v-model="form.title"
                                        type="text"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="e.g., Cozy 2BR Apartment Near Campus"
                                    />
                                    <p v-if="form.errors.title" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.title }}
                                    </p>
                                </div>

                                <!-- Property Type -->
                                <div>
                                    <label for="property_type" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Property Type <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="property_type"
                                        v-model="form.property_type"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    >
                                        <option value="">Select type</option>
                                        <option v-for="type in propertyTypes" :key="type.value" :value="type.value">
                                            {{ type.label }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.property_type" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.property_type }}
                                    </p>
                                </div>

                                <!-- City -->
                                <div>
                                    <label for="city" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        City <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="city"
                                        v-model="form.city"
                                        type="text"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="e.g., Manila"
                                    />
                                    <p v-if="form.errors.city" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.city }}
                                    </p>
                                </div>

                                <!-- Address -->
                                <div class="sm:col-span-2">
                                    <label for="address" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Address <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="address"
                                        v-model="form.address"
                                        type="text"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="Complete address"
                                    />
                                    <p v-if="form.errors.address" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.address }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Property Details -->
                        <div class="mb-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
                                Property Details
                            </h3>

                            <div class="grid gap-6 sm:grid-cols-3">
                                <!-- Bedrooms -->
                                <div>
                                    <label for="bedrooms" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Bedrooms <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="bedrooms"
                                        v-model="form.bedrooms"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    >
                                        <option v-for="num in bedroomOptions" :key="num" :value="num">
                                            {{ num }} {{ num === 1 ? 'Bedroom' : 'Bedrooms' }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.bedrooms" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.bedrooms }}
                                    </p>
                                </div>

                                <!-- Bathrooms -->
                                <div>
                                    <label for="bathrooms" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Bathrooms <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="bathrooms"
                                        v-model="form.bathrooms"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    >
                                        <option v-for="num in bathroomOptions" :key="num" :value="num">
                                            {{ num }} {{ num === 1 ? 'Bathroom' : 'Bathrooms' }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.bathrooms" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.bathrooms }}
                                    </p>
                                </div>

                                <!-- Rent Price -->
                                <div>
                                    <label for="rent_price" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Monthly Rent <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                                        <input
                                            id="rent_price"
                                            v-model="form.rent_price"
                                            type="number"
                                            min="0"
                                            step="100"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-2 pl-8 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            placeholder="0"
                                        />
                                    </div>
                                    <p v-if="form.errors.rent_price" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.rent_price }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
                                Description
                            </h3>

                            <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Detailed Description <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="5"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Describe your property in detail..."
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-1 text-sm text-red-500">
                                {{ form.errors.description }}
                            </p>
                        </div>

                        <!-- Amenities -->
                        <div class="mb-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
                                Amenities
                            </h3>

                            <!-- Selected Amenities -->
                            <div v-if="form.amenities.length > 0" class="mb-4 flex flex-wrap gap-2">
                                <span
                                    v-for="(amenity, index) in form.amenities"
                                    :key="index"
                                    class="flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-sm font-medium text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200"
                                >
                                    {{ amenity }}
                                    <button
                                        type="button"
                                        @click="removeAmenity(index)"
                                        class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400"
                                    >
                                        ×
                                    </button>
                                </span>
                            </div>

                            <!-- Add Amenity -->
                            <div class="flex gap-2">
                                <input
                                    v-model="amenityInput"
                                    type="text"
                                    @keydown.enter.prevent="addAmenity"
                                    class="flex-1 rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Type and press Enter to add"
                                />
                                <button
                                    type="button"
                                    @click="addAmenity"
                                    class="rounded-lg bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                >
                                    Add
                                </button>
                            </div>

                            <!-- Quick Select -->
                            <div class="mt-4">
                                <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">Quick select:</p>
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        v-for="amenity in amenityOptions"
                                        :key="amenity"
                                        type="button"
                                        @click="form.amenities.includes(amenity) || form.amenities.push(amenity)"
                                        :class="[
                                            'rounded-full px-3 py-1 text-sm',
                                            form.amenities.includes(amenity)
                                                ? 'bg-indigo-600 text-white'
                                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                                        ]"
                                        :disabled="form.amenities.includes(amenity)"
                                    >
                                        {{ amenity }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Image URL -->
                        <div class="mb-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
                                Images
                            </h3>

                            <label for="image_url" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Image URL
                            </label>
                            <input
                                id="image_url"
                                v-model="form.image_url"
                                type="url"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="https://example.com/image.jpg"
                            />
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Provide a direct link to an image of your property
                            </p>
                            <p v-if="form.errors.image_url" class="mt-1 text-sm text-red-500">
                                {{ form.errors.image_url }}
                            </p>
                        </div>

                        <!-- Contact Information -->
                        <div class="mb-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
                                Contact Information
                            </h3>

                            <div class="grid gap-6 sm:grid-cols-2">
                                <!-- Contact Email -->
                                <div>
                                    <label for="contact_email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Contact Email <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="contact_email"
                                        v-model="form.contact_email"
                                        type="email"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="your@email.com"
                                    />
                                    <p v-if="form.errors.contact_email" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.contact_email }}
                                    </p>
                                </div>

                                <!-- Contact Phone -->
                                <div>
                                    <label for="contact_phone" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Contact Phone
                                    </label>
                                    <input
                                        id="contact_phone"
                                        v-model="form.contact_phone"
                                        type="tel"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="+1 234 567 8900"
                                    />
                                    <p v-if="form.errors.contact_phone" class="mt-1 text-sm text-red-500">
                                        {{ form.errors.contact_phone }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-4 border-t border-gray-200 pt-8 dark:border-gray-700">
                            <Link
                                :href="route('dashboard')"
                                class="rounded-lg border border-gray-300 px-6 py-2.5 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-lg bg-indigo-600 px-6 py-2.5 font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                            >
                                {{ form.processing ? 'Creating...' : 'Create Listing' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

