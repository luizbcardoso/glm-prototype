<script setup>
import { ref, onMounted } from 'vue';
import { VueFlow, useVueFlow } from '@vue-flow/core';
import '@vue-flow/core/dist/style.css';
import '@vue-flow/core/dist/theme-default.css';
import GraphNode from '@/Components/GraphNode.vue';
import axios from 'axios';

const props = defineProps({
    userId: { type: Number, required: true },
    userTipo: { type: String, required: true },
});

const nodes = ref([]);
const edges = ref([]);
const loading = ref(true);
const error = ref(null);
const selectedNode = ref(null);

const nodeTypes = { demand: GraphNode, offer: GraphNode, transport: GraphNode };

onMounted(async () => {
    try {
        const { data } = await axios.get('/api/graph');
        if (data.type === 'graph') {
            const layout = layoutNodes(data.nodes, data.edges);
            nodes.value = layout;
            edges.value = data.edges;
        } else {
            nodes.value = [];
            edges.value = [];
        }
    } catch (e) {
        error.value = 'Erro ao carregar grafo';
    } finally {
        loading.value = false;
    }
});

function layoutNodes(rawNodes, rawEdges) {
    const byType = { demand: [], offer: [], transport: [] };
    const map = {};

    rawNodes.forEach(n => {
        if (byType[n.type]) byType[n.type].push(n);
    });

    const COL = 400, ROW = 130;

    byType.demand.forEach((n, i) => { n.position = { x: 0, y: i * ROW }; map[n.id] = n; });
    byType.offer.forEach((n, i) => { n.position = { x: COL, y: i * ROW }; map[n.id] = n; });
    byType.transport.forEach((n, i) => { n.position = { x: COL * 2, y: i * ROW }; map[n.id] = n; });

    return Object.values(map);
}

function onNodeClick(event) { selectedNode.value = event.node; }
function onPaneClick() { selectedNode.value = null; }

function statusClass(s) {
    const map = { aberta: 'bg-yellow-100 text-yellow-700', disponivel: 'bg-green-100 text-green-700', aceita: 'bg-blue-100 text-blue-700', fechada: 'bg-gray-100 text-gray-500', pendente: 'bg-orange-100 text-orange-700' };
    return map[s] || 'bg-gray-100';
}
</script>

<template>
    <div class="relative w-full h-[500px] border border-gray-200 rounded-xl overflow-hidden bg-gray-50/50">
        <div v-if="loading" class="absolute inset-0 flex items-center justify-center bg-white/70 z-10">
            <p class="text-gray-400">Carregando rede...</p>
        </div>

        <div v-if="error" class="absolute inset-0 flex items-center justify-center bg-white/70 z-10">
            <p class="text-red-500">{{ error }}</p>
        </div>

        <VueFlow
            v-if="!loading && !error"
            :nodes="nodes"
            :edges="edges"
            :node-types="nodeTypes"
            fit-view-on-init
            @node-click="onNodeClick"
            @pane-click="onPaneClick"
        >
            <template #edge-label="{ edge }">
                <div class="text-[10px] bg-white px-1.5 py-0.5 rounded shadow-sm border border-gray-100 text-gray-600">
                    {{ edge.label }}
                </div>
            </template>
        </VueFlow>

        <!-- Detalhes do nó -->
        <div v-if="selectedNode" class="absolute bottom-3 left-3 right-3 bg-white rounded-lg shadow-lg p-3 border z-20 max-w-sm text-xs">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-semibold">{{ selectedNode.data.label }}</p>
                    <p class="text-gray-400 mt-0.5">
                        {{ { demand: 'Demanda', offer: 'Oferta', transport: 'Transporte' }[selectedNode.data.type] }}
                        · {{ selectedNode.data.user_name }}
                    </p>
                    <p v-if="selectedNode.data.status" class="mt-1">
                        <span :class="statusClass(selectedNode.data.status)" class="px-2 py-0.5 rounded-full">
                            {{ selectedNode.data.status }}
                        </span>
                    </p>
                </div>
                <button @click="selectedNode = null" class="text-gray-300 hover:text-gray-500 ml-2">&times;</button>
            </div>
        </div>
    </div>
</template>
