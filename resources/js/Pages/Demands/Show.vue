<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({ demand: Object });
</script>

<template>
    <Head title="Demanda" />

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4">
            <Link href="/demands" class="text-blue-600 text-sm hover:underline mb-4 inline-block">← Voltar</Link>

            <div class="bg-white rounded-xl border p-6">
                <div class="flex justify-between mb-4">
                    <h1 class="text-xl font-bold">{{ demand.product?.name }}</h1>
                    <span class="text-sm px-3 py-1 rounded-full font-medium"
                          :class="{ 'bg-yellow-100 text-yellow-700': demand.status === 'aberta', 'bg-green-100 text-green-700': demand.status === 'fechada' }">{{ demand.status }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-gray-400">Criado por</p><p class="font-medium">{{ demand.user?.name }}</p></div>
                    <div><p class="text-gray-400">Quantidade</p><p class="font-medium">{{ demand.quantidade }} {{ demand.product?.unidade }}</p></div>
                    <div><p class="text-gray-400">Preço máximo</p><p class="font-medium">R$ {{ Number(demand.preco_max).toFixed(2) }}</p></div>
                    <div><p class="text-gray-400">Restante</p><p class="font-medium">{{ demand.quantidade_remanescente }} {{ demand.product?.unidade }}</p></div>
                </div>

                <div v-if="demand.descricao" class="mt-4 pt-4 border-t">
                    <p class="text-gray-400 text-sm">Descrição</p>
                    <p class="text-sm mt-1">{{ demand.descricao }}</p>
                </div>
            </div>

            <!-- Conexões -->
            <div v-if="demand.connections?.length" class="mt-6">
                <h2 class="text-lg font-semibold mb-3">Conexões ({{ demand.connections.length }})</h2>
                <div class="space-y-2">
                    <div v-for="conn in demand.connections" :key="conn.id"
                         class="bg-white rounded-lg border p-3 text-sm">
                        <p><strong>{{ conn.offer?.user?.name }}</strong> — {{ conn.quantidade_fechada }} @ R$ {{ Number(conn.preco_fechado).toFixed(2) }}</p>
                        <p class="text-xs text-gray-400 mt-1">Status: {{ conn.status }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
