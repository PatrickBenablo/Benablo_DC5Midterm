<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const propertyTypes = [
    { name: 'Dormitory', icon: '🏠' },
    { name: 'Apartment', icon: '🏢' },
    { name: 'Studio', icon: '📍' },
    { name: 'House', icon: '🏡' },
    { name: 'Condominium', icon: '🏬' },
];
</script>

<template>
    <Head title="Welcome - Benablo Rentals" />
    
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 dark:bg-gradient-to-br dark:from-gray-900 dark:to-gray-800">
        <nav class="bg-white/80 backdrop-blur-md shadow-sm dark:bg-gray-900/80">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between items-center">
                    <div class="flex items-center">
                        <Link href="/" class="flex items-center gap-2">
                            <svg class="h-8 w-8 text-indigo-600" viewBox="0 0 24 24" fill="none">
                                <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2"/>
                                <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            <span class="text-xl font-bold text-gray-900 dark:text-white">Benablo Rentals</span>
                        </Link>
                    </div>
                    
                    <div class="flex items-center gap-4" v-if="canLogin">
                        <template v-if="$page.props.auth.user">
                            <Link :href="route('dashboard')" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                Dashboard
                            </Link>
                        </template>
                        <template v-else>
                            <Link :href="route('login')" class="text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-300">
                                Log in
                            </Link>
                            <Link v-if="canRegister" :href="route('register')" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                Register
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <section class="py-20 text-center">
            <div class="mx-auto max-w-7xl px-4">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white sm:text-6xl">
                    Find Your Perfect <span class="text-indigo-600">Home</span>
                </h1>
                <p class="mt-6 text-lg text-gray-600 dark:text-gray-300">
                    Discover dormitories, apartments, and rental properties near your campus or workplace.
                </p>
                
                <div class="mt-10 flex justify-center">
                    <Link :href="route('listings.index')" class="rounded-lg bg-indigo-600 px-8 py-3 text-lg font-medium text-white hover:bg-indigo-700">
                        Browse Listings
                    </Link>
                </div>
            </div>
        </section>

        <section class="bg-white/50 py-16 dark:bg-gray-900/50">
            <div class="mx-auto max-w-7xl px-4 text-center">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-10">Browse by Property Type</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
                    <Link v-for="type in propertyTypes" :key="type.name" :href="route('listings.index')"
                        class="group flex flex-col items-center rounded-xl bg-white p-6 shadow-sm hover:shadow-md dark:bg-gray-800">
                        <span class="text-4xl mb-3">{{ type.icon }}</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-indigo-600">{{ type.name }}</span>
                    </Link>
                </div>
            </div>
        </section>

        <section class="bg-indigo-600 py-16 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Have a Property to Rent?</h2>
            <p class="text-indigo-200 mb-8 max-w-2xl mx-auto">List your dormitory, apartment, or house on Benablo Rentals.</p>
            <Link v-if="$page.props.auth.user" :href="route('rentals.create')" class="inline-block rounded-lg bg-white px-8 py-3 text-lg font-medium text-indigo-600 hover:bg-indigo-50">Create Listing</Link>
            <Link v-else :href="route('register')" class="inline-block rounded-lg bg-white px-8 py-3 text-lg font-medium text-indigo-600 hover:bg-indigo-50">Get Started</Link>
        </section>

        <footer class="bg-gray-900 py-12 text-center">
            <p class="text-gray-400">© 2024 Benablo Rentals. All rights reserved.</p>
        </footer>
    </div>
</template>
