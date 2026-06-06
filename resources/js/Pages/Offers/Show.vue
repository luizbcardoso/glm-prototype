<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({ offer: Object });
</script>

<template>
    <Head title="Oferta" />

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4">
            <Link href="/offers" class="text-green-600 text-sm hover:underline mb-4 inline-block">← Voltar</Link>

            <div class="bg-white rounded-xl border p-6">
                <div class="flex justify-between mb-4">
                    <h1 class="text-xl font-bold">{{ offer.product?.name }}</h1>
                    <span class="text-sm px-3 py-1 rounded-full font-medium"
                          :class="{
                              'bg-green-100 text-green-700': offer.status === 'disponivel',
                              'bg-yellow-100 text-yellow-700': offer.status === 'negociando',
                          }">{{ offer.status }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-gray-400">Oferecido por</p><p class="font-medium">{{ offer.user?.name }}</p></div>
                    <div><p class="text-gray-400">Quantidade disponível</p><p class="font-medium">{{ offer.quantidade_disponivel }} {{ offer.product?.unidade }}</p></div>
                    <div><p class="text-gray-400">Preço mínimo</p><p class="font-medium">R$ {{ Number(offer.preco_min).toFixed(2) }}</p></div>
                    <div v-if="offer.localizacao"><p class="text-gray-400">Localização</p><p class="font-medium">{{ offer.localizacao }}</p></div>
                </div>

                <div v-if="offer.descricao" class="mt-4 pt-4 border-t">
                    <p class="text-gray-400 text-sm">Descrição</p>
                    <p class="text-sm mt-1">{{ offer.descricao }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
