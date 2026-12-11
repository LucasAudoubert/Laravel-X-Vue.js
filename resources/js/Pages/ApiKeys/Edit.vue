<template>
    <AppLayout title="Modifier une clé API">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Modifier {{ apiKey.name }}
                </h2>
                <Link
                    :href="route('api-keys.index')"
                    class="text-sm text-gray-600 hover:underline"
                >
                    ← Retour
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-xl sm:rounded-lg">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Nom de la clé
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                required
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-800 focus:ring-gray-800"
                                :class="{ 'border-red-500': form.errors.name }"
                            />
                            <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                                {{ form.errors.name }}
                            </div>
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:bg-gray-400"
                        >
                            Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

export default {
    name: 'Edit',
    components: {
        AppLayout,
        Link,
    },
    props: {
        apiKey: Object,
    },
    data() {
        return {
            form: this.$inertia.form({
                name: this.apiKey.name,
            }),
        };
    },
    methods: {
        submit() {
            this.form.put(route('api-keys.update', { api_key: this.apiKey }));
        },
    },
};
</script>
