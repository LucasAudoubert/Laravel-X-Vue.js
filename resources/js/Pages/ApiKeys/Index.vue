<template>
    <AppLayout title="Clés API">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Clés API
                </h2>
                <Link
                    :href="route('api-keys.create')"
                    class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    Créer une clé API
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div
                    v-if="$page.props.newApiKey"
                    class="rounded-lg border border-amber-300 bg-amber-50 p-4 shadow-sm"
                >
                    <p class="font-semibold text-amber-900">
                        Votre nouvelle clé API (affichée une seule fois) :
                    </p>
                    <p class="mt-1 text-sm text-amber-800">
                        Copiez-la maintenant et conservez-la en lieu sûr. Pour des raisons de sécurité, elle ne pourra plus être affichée.
                    </p>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <code class="rounded bg-white px-3 py-2 font-mono text-sm text-gray-900 border border-amber-200 break-all">
                            {{ $page.props.newApiKey }}
                        </code>
                        <button
                            type="button"
                            class="rounded-md bg-amber-700 px-3 py-2 text-sm font-medium text-white hover:bg-amber-800"
                            @click="copyKey($page.props.newApiKey)"
                        >
                            {{ copied ? 'Copiée !' : 'Copier' }}
                        </button>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                    <div v-if="apiKeys.length === 0" class="p-6 text-gray-500">
                        Aucune clé API pour le moment.
                    </div>
                    <div v-else class="divide-y divide-gray-200">
                        <div
                            v-for="apiKey in apiKeys"
                            :key="apiKey.uuid"
                            class="flex flex-wrap items-center justify-between gap-4 p-6"
                        >
                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ apiKey.name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    ID : {{ apiKey.uuid }} · Créée le {{ formatDate(apiKey.created_at) }}
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <Link
                                    :href="route('api-keys.edit', { api_key: apiKey })"
                                    class="text-sm text-gray-600 hover:underline"
                                >
                                    Modifier
                                </Link>
                                <Link
                                    :href="route('api-keys.destroy', { api_key: apiKey })"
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
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

export default {
    name: 'Index',
    components: {
        AppLayout,
        Link,
    },
    props: {
        apiKeys: Array,
    },
    data() {
        return {
            copied: false,
        };
    },
    methods: {
        async copyKey(key) {
            if (navigator.clipboard) {
                await navigator.clipboard.writeText(key);
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('fr-FR', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
            });
        },
    },
};
</script>
