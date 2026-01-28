<script setup>
	import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
	import { Head } from '@inertiajs/vue3';

	defineProps({
		trips: {
			type: Object,
		},
	});
</script>

<template>
    <Head title="All Trips" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                All Trips
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="px-10 py-10 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <table class="w-full text-white">
						<tbody>
							<tr class="text-gray-400">
								<th>Id</th>
								<th>Start Time</th>
								<th>End Time</th>
								<th>Bike Id</th>
								<th>Duration</th>
								<th>From Station</th>
								<th>To Station</th>
								<th>User Type</th>
								<th>Gender</th>
								<th>Birth Year</th>
							</tr>
							<tr v-for="trip in trips.data" :key="trip.id" class="text-center">
								<td class="border-t py-4 px-4">{{ trip.id }}</td>
								<td class="border-t py-4 px-4">{{ trip.start_time }}</td>
								<td class="border-t py-4 px-4">{{ trip.end_time }}</td>
								<td class="border-t py-4 px-4">{{ trip.bike_id }}</td>
								<td class="border-t py-4 px-4">{{ trip.duration }}</td>
								<td class="border-t py-4 px-4">{{ trip.from_station_name }}</td>
								<td class="border-t py-4 px-4">{{ trip.to_station_name }}</td>
								<td class="border-t py-4 px-4">{{ trip.user_type }}</td>
								<td class="border-t py-4 px-4">{{ trip.user_type === 'Subscriber' ? trip.gender : 'N/A' }}</td>
								<td class="border-t py-4 px-4">{{ trip.user_type === 'Subscriber' ? trip.birth_year : 'N/A' }}</td>
							</tr>
						</tbody>
					</table>
					<div class="mt-10">
						<a 
							v-for="link in trips.links"
							v-bind:key="link.current_page" 
							:href="link.url" 
							v-html="link.label"
							class="px-1"
							:class="[
								(link.url ? '' : 'text-gray-100'),
								(link.active ? 'font-bold text-gray-700' : 'text-gray-100')
							]"
						></a>
					</div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
