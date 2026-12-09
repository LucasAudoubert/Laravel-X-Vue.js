<template>
    <MusicLayout>
        <template #title>Mes musiques</template>

        <template #action>
            <Link :href="route('tracks.create')" class="rounded-md bg-gray-800 px-4 py-2 text-white">
                Ajouter une musique
            </Link>
        </template>

        <template #content>
            <div class="grid grid-cols-2 gap-4 pb-8 sm:grid-cols-3 lg:grid-cols-5">
                <Track
                    v-for="track in tracks"
                    :key="track.uuid"
                    :track="track"
                    @play="play"
                />
            </div>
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
    data() {
        return {
            audio: null,
        };
    },
    methods: {
        play(track) {
            this.audio?.pause();
            this.audio = new Audio('/storage/' + track.music);
            this.audio.play();
        },
    },
    unmounted() {
        this.audio?.pause();
    },
};
</script>
