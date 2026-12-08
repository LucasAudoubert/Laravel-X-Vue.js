<template>
    <MusicLayout>
        <template #title>
            Mes musiques
        </template>

        <template #content>
            <div
                v-for="track in tracks"
                :key="track.uuid"
            >
                {{ track.title }} - {{ track.artist }}
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        props: {
            tracks: Array,
        },
        components: {
            MusicLayout,
        }
    }
</script>
