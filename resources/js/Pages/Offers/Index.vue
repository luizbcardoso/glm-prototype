<script setup>
import { ref, onMounted } from 'vue';
import { usePage, Head, Link } from '@inertiajs/vue3';
import axios from 'axios';

const offers = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await axios.get('/api/offers');
        offers.value = data.data || [];
    } catch { offers.value = []; }
    finally { loading.value = false; }
});
</script>

<template>
    <Head title="Ofertas" />

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold">Ofertas</h1>
                <Link href="/offers/create" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">+ Nova Oferta</Link>
            </div>

            <div v-if="loading" class="text-gray-400 text-sm">Carregando...</div>
            <div v-else-if="offers.length === 0" class="text-center text-gray-400 py-12">Nenhuma oferta encontrada.</div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="o in offers" :key="o.id" class="bg-white rounded-xl border p-4 hover:shadow-sm">
                    <div class="flex justify-between mb-2">
                        <h3 class="font-semibold text-sm">{{ o.product?.name }}</h3>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-medium"
                              :class="{
                                  'bg-green-100 text-green-700': o.status === 'disponivel',
                                  'bg-yellow-100 text-yellow-700': o.status === 'negociando',
                                  'bg-gray-100 text-gray-500': o.status === 'fechada',
                              }">{{ o.status }}</span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-0.5">
                        <p>Qtd: <strong>{{ o.quantidade_disponivel }}</strong></p>
                        <p>Mín: <strong>R$ {{ Number(o.preco_min).toFixed(2) }}</strong></p>
                        <p v-if="o.localizacao">{{ o.localizacao }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-gray-100">
                        <Link :href="`/offers/${o.id}`" class="text-green-600 text-xs hover:underline">Ver detalhes</Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
