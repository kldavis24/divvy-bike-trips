<script setup>
	import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
	import { Head } from '@inertiajs/vue3';
	import Links from './Links.vue';
	defineProps({
		stations: {
			type: Object,
		},
	});
</script>

<template>
	<Head title="Most Departed Station To Another Station" />

	<AuthenticatedLayout>
		<template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Most Departed Station To Another Station
            </h2>
			<Links />
        </template>

		<div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
				<div
					class="py-10 px-10 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
				>
					<table class="w-full text-white">
						<tbody>
							<tr class="text-gray-400">
								<th>Id</th>
								<th>Name</th>
								<th>Departures</th>
							</tr>
							<tr v-for="station in stations" class="hover:bg-gray-100 hover:text-gray-500 text-center">
								<td class="border-t py-4 px-4">{{ station.id }}</td>
								<td class="border-t py-4 px-4">{{ station.name }}</td>
								<td class="border-t py-4 px-4">{{ station.departures }}</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</AuthenticatedLayout>
</template>
