<template>
    <MusicLayout>
        <template #title>
            Mes playlists
        </template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-700"
            >
                Créer une playlist
            </Link>
        </template>

        <template #content>
            <div v-if="playlists.length === 0" class="text-gray-500">
                Aucune playlist pour le moment.
            </div>
            <div v-else class="space-y-3 pb-8">
                <div
                    v-for="playlist in playlists"
                    :key="playlist.uuid"
                    class="flex items-center justify-between rounded-lg bg-white p-4 shadow"
                >
                    <span class="font-semibold">{{ playlist.title }}</span>
                    <div class="flex items-center gap-4">
                        <Link
                            :href="route('playlists.edit', { playlist: playlist })"
                            class="text-sm text-gray-600 hover:underline"
                        >
                            Modifier
                        </Link>
                        <Link
                            :href="route('playlists.destroy', { playlist: playlist })"
                            as="button"
                            method="delete"
                            preserve-scroll
                            class="text-sm text-red-600 hover:underline"
                        >
                            Supprimer
                        </Link>
                    </div>
                </div>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';

export default {
    name: 'Index',
    components: {
        Link,
        MusicLayout,
    },
    props: {
        playlists: Array,
    },
};
</script>
