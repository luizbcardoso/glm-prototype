<script setup>
import { ref, onMounted } from 'vue';
import { usePage, Head, Link } from '@inertiajs/vue3';
import axios from 'axios';

const demands = ref([]);
const loading = ref(true);
const filters = ref({ product_id: '', status: '' });

async function load() {
    loading.value = true;
    try {
        const params = {};
        if (filters.value.product_id) params.product_id = filters.value.product_id;
        if (filters.value.status) params.status = filters.value.status;
        const { data } = await axios.get('/api/demands', { params });
        demands.value = data.data || [];
    } catch { demands.value = []; }
    finally { loading.value = false; }
}

onMounted(load);
</script>

<template>
    <Head title="Demandas" />

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold">Demandas</h1>
                <Link href="/demands/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">+ Nova Demanda</Link>
            </div>

            <div v-if="loading" class="text-gray-400 text-sm">Carregando...</div>

            <div v-else-if="demands.length === 0" class="text-center text-gray-400 py-12">
                Nenhuma demanda encontrada.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="d in demands" :key="d.id" class="bg-white rounded-xl border p-4 hover:shadow-sm">
                    <div class="flex justify-between mb-2">
                        <h3 class="font-semibold text-sm">{{ d.product?.name }}</h3>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-medium"
                              :class="{
                                  'bg-yellow-100 text-yellow-700': d.status === 'aberta',
                                  'bg-green-100 text-green-700': d.status === 'fechada',
                                  'bg-gray-100 text-gray-500': d.status === 'cancelada',
                              }">{{ d.status }}</span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-0.5">
                        <p>Qtd: <strong>{{ d.quantidade }}</strong></p>
                        <p>Máx: <strong>R$ {{ Number(d.preco_max).toFixed(2) }}</strong></p>
                        <p v-if="d.quantidade_remanescente != null">Restam: <strong>{{ d.quantidade_remanescente }}</strong></p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-gray-100">
                        <Link :href="`/demands/${d.id}`" class="text-blue-600 text-xs hover:underline">Ver detalhes</Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
