<script setup>
    import NavLink from '@/Components/NavLink.vue';
</script>

<template>
    <NavLink 
        href="/stations/most_arrived"
        class="text-blue-500 hover:underline"
        :class="{'font-bold underline' : $page.component === 'Stations/MostArrived' }"
    >
        Most Arrived At
    </NavLink>
    <NavLink 
        href="/stations/most_departed"
        class="ml-6 text-blue-500 hover:underline"
        :class="{'font-bold underline' : $page.component === 'Stations/MostDeparted' }"
    >
        Most Departed
    </NavLink>
    <NavLink 
        href="/stations/most_departed_to_other"
        class="ml-6 text-blue-500 hover:underline"
        :class="{'font-bold underline' : $page.component === 'Stations/MostDeparturesToOther' }"
    >
        Most Departed To Another Station
    </NavLink>
    <NavLink 
        href="/stations/most_connected"
        class="ml-6 text-blue-500 hover:underline"
        :class="{'font-bold underline' : $page.component === 'Stations/Busiest' }"
    >
        Most Connected Stations
    </NavLink>
</template>