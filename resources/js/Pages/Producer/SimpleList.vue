<script setup>
import { ref, onMounted } from 'vue';
import { usePage, Head, Link } from '@inertiajs/vue3';
import axios from 'axios';

const user = usePage().props.auth.user;
const offers = ref([]);
const connections = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const [offRes, connRes] = await Promise.all([
            axios.get('/api/offers', { params: { user_id: user.id } }),
            axios.get('/api/connections'),
        ]);
        offers.value = offRes.data.data || [];
        connections.value = connRes.data.data || [];
    } catch { /* silent */ }
    finally { loading.value = false; }
});
</script>

<template>
    <Head title="Minhas Conexões" />

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-2xl font-bold mb-6">Minhas Conexões</h1>

            <div v-if="loading" class="text-gray-400">Carregando...</div>

            <div v-else class="space-y-8">
                <!-- Ofertas -->
                <section>
                    <h2 class="text-lg font-semibold mb-3">Minhas Ofertas ({{ offers.length }})</h2>
                    <div v-if="offers.length === 0" class="text-sm text-gray-400 bg-gray-50 rounded-xl p-6 text-center">
                        Você ainda não criou ofertas.
                        <Link href="/offers/create" class="block text-green-600 mt-2">Criar oferta</Link>
                    </div>
                    <div v-else class="space-y-2">
                        <div v-for="o in offers" :key="o.id"
                             class="bg-white rounded-lg border p-3 text-sm flex justify-between">
                            <div>
                                <strong>{{ o.product?.name }}</strong> — {{ o.quantidade_disponivel }} {{ o.product?.unidade }} disponíveis
                                <p class="text-xs text-gray-400 mt-0.5">R$ {{ Number(o.preco_min).toFixed(2) }}</p>
                            </div>
                            <span class="text-[10px] px-2 py-0.5 rounded-full self-start"
                                  :class="o.status === 'disponivel' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'">{{ o.status }}</span>
                        </div>
                    </div>
                </section>

                <!-- Conexões -->
                <section>
                    <h2 class="text-lg font-semibold mb-3">Conexões ({{ connections.length }})</h2>
                    <div v-if="connections.length === 0" class="text-sm text-gray-400 bg-gray-50 rounded-xl p-6 text-center">
                        Nenhuma conexão ainda. Crie uma oferta para começar.
                    </div>
                    <div v-else class="space-y-2">
                        <div v-for="c in connections" :key="c.id"
                             class="bg-white rounded-lg border p-3 text-sm">
                            <p><strong>{{ c.product?.name }}</strong> — {{ c.quantidade_fechada }} @ R$ {{ Number(c.preco_fechado).toFixed(2) }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ c.demand?.user?.name || 'Comprador' }} · Status: {{ c.status }}
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
