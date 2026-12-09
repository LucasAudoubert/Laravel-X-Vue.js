<template>
  <MusicLayout>
    <template #title>Ajouter une musique</template>

    <template #action>
      <Link :href="route('tracks.index')" class="text-gray-600 hover:underline">
        ← Retour
      </Link>
    </template>

    <template #content>
      <form @submit.prevent="submit" class="max-w-md space-y-4">
        <div>
          <label for="title" class="block">Titre</label>
          <input
            id="title"
            type="text"
            v-model="form.title"
            required
            class="w-full rounded-md"
          />
          <div class="text-red-600">{{ form.errors.title }}</div>
        </div>

        <div>
          <label for="artist" class="block">Artiste</label>
          <input
            id="artist"
            type="text"
            v-model="form.artist"
            required
            class="w-full rounded-md"
          />
          <div class="text-red-600">{{ form.errors.artist }}</div>
        </div>

        <div>
          <label for="music" class="block">Musique</label>
          <input
            id="music"
            type="file"
            accept=".mp3,.wav"
            required
            @change="form.music = $event.target.files[0]"
          />
          <div class="text-red-600">{{ form.errors.music }}</div>
        </div>

        <div>
          <label for="image" class="block">Image</label>
          <input
            id="image"
            type="file"
            accept="image/*"
            @change="form.image = $event.target.files[0]"
          />
          <div class="text-red-600">{{ form.errors.image }}</div>
        </div>

        <label class="block">
          <input type="checkbox" v-model="form.display" /> Afficher
        </label>

        <button
          type="submit"
          :disabled="form.processing"
          class="rounded-md bg-gray-800 px-4 py-2 text-white"
        >
          Ajouter
        </button>
      </form>
    </template>
  </MusicLayout>
</template>

<script>
import { Link } from "@inertiajs/vue3";
import MusicLayout from "@/Layouts/MusicLayout.vue";

export default {
  name: "Create",
  components: {
    Link,
    MusicLayout,
  },
  data() {
    return {
      form: this.$inertia.form({
        title: "",
        artist: "",
        music: null,
        image: null,
        display: true,
      }),
    };
  },
  methods: {
    submit() {
      this.form.post(route("tracks.store"));
    },
  },
};
</script>