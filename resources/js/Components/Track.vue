<template>
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <img
            v-if="track.image"
            :src="'/storage/' + track.image"
            :alt="track.title"
            class="aspect-square w-full object-cover"
        />
        <div v-else class="aspect-square w-full bg-gray-200" />

        <div class="flex flex-col gap-2 p-3">
            <div>
                <p class="truncate font-semibold">{{ track.title }}</p>
                <p class="truncate text-sm text-gray-500">{{ track.artist }}</p>
            </div>
            <button
                type="button"
                class="rounded-md bg-gray-800 px-3 py-2 text-sm text-white hover:bg-gray-700"
                @click="$emit('play', track)"
            >
                Écouter
            </button>
            <Link
                v-if="$page.props.isAdmin"
                :href="route('tracks.edit', track.uuid)"
                class="text-center text-sm text-gray-600 hover:underline"
            >
                Modifier
            </Link>
            <button
                v-if="$page.props.isAdmin"
                type="button"
                class="text-sm text-red-600 hover:underline"
                @click.stop="destroy"
            >
                Supprimer
            </button>
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
    name: 'Track',
    components: {
        Link,
    },
    props: {
        track: Object,
    },
    emits: ['play'],
    methods: {
        destroy() {
            if (confirm('Supprimer « ' + this.track.title + ' » ?')) {
                this.$inertia.delete(route('tracks.destroy', this.track.uuid));
            }
        },
    },
};
</script>
