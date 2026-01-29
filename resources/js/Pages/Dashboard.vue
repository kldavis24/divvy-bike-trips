<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h2 class="text-xl">A project using downloaded Divvy E-bike historical data, which they make available for public download.</h2>
                        <h2 class="text-lg mt-10">Using this data, I had some fun creating a few queries to produce the following:</h2>
                        <ul class="space-y-1 text-body list-disc list-inside">
                            <li>
                                Top 10 most arrived at stations
                            </li>
                            <li>
                                Top 10 most departed stations
                            </li>
                            <li>
                                Top 10 stations where a bike was rented, and returned to another station
                            </li>
                            <li>
                                The two stations which have the most rentals and returns between each other (with count)
                            </li>
                        </ul>
                        <p class="mt-10">
                            To learn more about Divvy e-bikes, and the data they make public, visit their <a class="text-blue-400" target="_blank" href=" https://divvybikes.com/system-data">info page</a>
                        </p>
                        <p class="mt-10">
                            If you want to check out other historical trip data from Divvy, <a class="text-blue-400" target="_blank" href="https://divvy-tripdata.s3.amazonaws.com/index.html">here is their s3 bucket.</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
