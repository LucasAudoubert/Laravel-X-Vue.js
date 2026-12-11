<template>
    <MusicLayout>
        <template #title>Mes musiques</template>

        <template #action>
            <div class="flex items-center gap-3">
                <input
                    id="search"
                    v-model="search"
                    type="search"
                    name="search"
                    placeholder="Rechercher..."
                    class="rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-800 focus:ring-gray-800"
                />
                <Link
                    v-if="$page.props.isAdmin"
                    :href="route('tracks.create')"
                    class="rounded-md bg-gray-800 px-4 py-2 text-white"
                >
                    Ajouter une musique
                </Link>
            </div>
        </template>

        <template #content>
            <div class="grid grid-cols-2 gap-4 pb-8 sm:grid-cols-3 lg:grid-cols-5">
                <Track
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    :track="track"
                    @play="handlePlay"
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
            currentTrack: null,
            search: '',
        };
    },
    computed: {
        filteredTracks() {
            const term = this.search.toLowerCase();

            return this.tracks.filter(
                (track) =>
                    track.title.toLowerCase().includes(term) ||
                    track.artist.toLowerCase().includes(term),
            );
        },
    },
    methods: {
        handlePlay(track) {
            const link = '/storage/' + track.music;

            if (!this.currentTrack) {
                this.audio = new Audio(link);
                this.audio.play();
            } else if (this.currentTrack !== track.uuid) {
                this.audio.pause();
                this.audio.src = link;
                this.audio.play();
            } else if (this.audio.paused) {
                this.audio.play();
            } else {
                this.audio.pause();
            }

            this.currentTrack = track.uuid;
        },
    },
    unmounted() {
        this.audio?.pause();
    },
};
</script>
