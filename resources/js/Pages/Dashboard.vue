<script setup>
import { ref, onMounted } from 'vue';
import { usePage, Head } from '@inertiajs/vue3';
import axios from 'axios';
import FlowGraph from '@/Pages/Graph/FlowGraph.vue';

const user = usePage().props.auth.user;
const feed = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await axios.get('/api/suggestions');
        feed.value = data;
    } catch {
        feed.value = [];
    } finally {
        loading.value = false;
    }
});

const tipoLabel = {
    produtor: 'Produtor Rural',
    cooperativa: 'Cooperativa',
    transportador: 'Transportador',
    exportador: 'Exportador',
    industria: 'Indústria',
}[user.tipo] || user.tipo;
</script>

<template>
    <Head title="Dashboard" />

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Olá, {{ user.name }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ tipoLabel }} · {{ user.email }}</p>
            </div>

            <!-- Feed inteligente -->
            <div v-if="!loading && feed.length" class="mb-8">
                <h2 class="text-lg font-semibold mb-3">Feed inteligente</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div v-for="(item, i) in feed" :key="i"
                         class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-sm transition-shadow">
                        <p class="font-medium text-sm text-gray-900">{{ item.titulo }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ item.descricao }}</p>
                    </div>
                </div>
            </div>

            <!-- Grafo (business) -->
            <div v-if="user.tipo !== 'produtor'" class="mb-8">
                <h2 class="text-lg font-semibold mb-3">Visão da rede</h2>
                <FlowGraph :user-id="user.id" :user-tipo="user.tipo" />
            </div>

            <!-- Produtor: mensagem simplificada -->
            <div v-else class="bg-blue-50 border border-blue-200 rounded-xl p-6 text-center">
                <p class="text-blue-700 font-medium">Bem-vindo ao GLM!</p>
                <p class="text-sm text-blue-600 mt-1">Crie ofertas e encontre compradores para seus produtos.</p>
            </div>
        </div>
    </div>
</template>
