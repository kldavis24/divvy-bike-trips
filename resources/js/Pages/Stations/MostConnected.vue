<script setup>
	import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
	import { Head } from '@inertiajs/vue3';
	import Links from './Links.vue';

	defineProps({
		stationA: {
			type: Object,
		},
		stationB: {
			type: Object,
		},
		connections: {
			type: Number,
		},
	});
</script>

<template>
	<Head title="Most Connected Stations" />

	<AuthenticatedLayout>
		<template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Most Connected Stations
            </h2>
			<Links />
        </template>

		<div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
				<div
					class="py-10 overflow-hidden text-center bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
				>
					<div class="mt-10">
						<h2 class="text-lg font-bold text-gray-400">First Station</h2>
						<p class="text-gray-100">
							<span class="font-bold">Id:</span> {{ stationA.id }}
						</p>
						<p class="text-gray-100">
							<span class="font-bold">Name:</span> {{ stationA.name }}
						</p>
					</div>

					<div class="mt-10">
						<h2 class="text-lg font-bold text-gray-400">Second Station</h2>
						<p class="text-gray-100">
							<span class="font-bold">Id:</span> {{ stationB.id }}
						</p>
						<p class="text-gray-100">
							<span class="font-bold">Name:</span> {{ stationB.name }}
						</p>
					</div>

					<div class="mt-10 mb-10">
						<h2 class="text-lg font-bold text-gray-400">Connections</h2>
						<p class="text-gray-100">{{ connections }}</p>
					</div>
				</div>
			</div>
		</div>
	</AuthenticatedLayout>
</template>
