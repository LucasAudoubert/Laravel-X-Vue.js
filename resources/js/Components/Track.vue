<template>
    <div>
        {{ track.title }} - {{ track.artist }}
    </div>
</template>    

<script>
export default {
    name: 'Track',
    props: {
        track: Object,
    }
}
</script>