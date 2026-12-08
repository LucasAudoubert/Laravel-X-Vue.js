<template>
    <MusicLayout>
        <template #title>Mes musiques</template>

        <template #action>
            <Link :href="route('tracks.create')" class="rounded-md bg-gray-800 px-4 py-2 text-white">
                Ajouter une musique
            </Link>
        </template>

        <template #content>
            <Track
                v-for="track in tracks"
                :key="track.uuid"
                :track="track"
            />
        </template>
    </MusicLayout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import Track from '@/Components/Track.vue';

export default {
    name: 'Index',
    components: {
        Link,
        MusicLayout,
        Track,
    },
    props: {
        tracks: Array,
    },
};
</script>
