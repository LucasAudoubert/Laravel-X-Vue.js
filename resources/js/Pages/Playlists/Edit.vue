<template>
    <MusicLayout>
        <template #title>
            Modifier {{ playlist.title }}
        </template>

        <template #action>
            <Link
                :href="route('playlists.index')"
                class="text-gray-600 hover:underline"
            >
                ← Retour
            </Link>
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-md space-y-4 pb-8">
                <div>
                    <label for="title" class="block">Titre</label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        required
                        class="w-full rounded-md"
                        :class="{ 'border-red-500': form.errors.title }"
                    />
                    <div v-if="form.errors.title" class="text-sm text-red-600">
                        {{ form.errors.title }}
                    </div>
                </div>

                <div>
                    <p class="mb-2 font-medium">Musiques</p>
                    <ul class="space-y-2">
                        <li
                            v-for="track in tracks"
                            :key="track.uuid"
                            class="flex items-center"
                        >
                            <input
                                :id="track.uuid"
                                v-model="form.tracks"
                                type="checkbox"
                                name="tracks"
                                class="mr-3 rounded"
                                :value="track.uuid"
                            />
                            <label :for="track.uuid" class="text-sm text-gray-700">
                                {{ track.title }} — {{ track.artist }}
                            </label>
                        </li>
                    </ul>
                    <div v-if="form.errors.tracks" class="mt-1 text-sm text-red-600">
                        {{ form.errors.tracks }}
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-md bg-gray-800 px-4 py-2 text-white disabled:bg-gray-400"
                >
                    Modifier la playlist
                </button>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';

export default {
    name: 'Edit',
    components: {
        Link,
        MusicLayout,
    },
    props: {
        playlist: Object,
        tracks: Array,
    },
    data() {
        return {
            form: this.$inertia.form({
                title: this.playlist.title,
                tracks: this.playlist.tracks.map((track) => track.uuid),
            }),
        };
    },
    methods: {
        submit() {
            this.form.put(route('playlists.update', { playlist: this.playlist }));
        },
    },
};
</script>
