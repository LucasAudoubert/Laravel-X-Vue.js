<template>
    <MusicLayout>
        <template #title>Modifier une musique</template>

        <template #action>
            <Link :href="route('tracks.index')" class="text-gray-600 hover:underline">
                ← Retour
            </Link>
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-md space-y-4">
                <div>
                    <label for="title" class="block">Titre</label>
                    <input id="title" type="text" v-model="form.title" required class="w-full rounded-md" />
                    <div class="text-red-600">{{ form.errors.title }}</div>
                </div>

                <div>
                    <label for="artist" class="block">Artiste</label>
                    <input id="artist" type="text" v-model="form.artist" required class="w-full rounded-md" />
                    <div class="text-red-600">{{ form.errors.artist }}</div>
                </div>

                <div>
                    <label class="block">
                        <input type="checkbox" v-model="form.display" /> Afficher
                    </label>
                    <div class="text-red-600">{{ form.errors.display }}</div>
                </div>

                <button type="submit" :disabled="form.processing" class="rounded-md bg-gray-800 px-4 py-2 text-white">
                    Modifier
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
        track: Object,
    },
    data() {
        return {
            form: this.$inertia.form({
                title: this.track.title,
                artist: this.track.artist,
                display: Boolean(this.track.display),
            }),
        };
    },
    methods: {
        submit() {
            this.form.put(route('tracks.update', this.track.uuid));
        },
    },
};
</script>
