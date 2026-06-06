<script setup>
import { computed } from 'vue';
import { Handle, Position } from '@vue-flow/core';

const props = defineProps({ data: Object });

const cores = {
    produtor: { bg: 'bg-green-50', border: 'border-green-300', dot: 'bg-green-400' },
    cooperativa: { bg: 'bg-blue-50', border: 'border-blue-300', dot: 'bg-blue-400' },
    transportador: { bg: 'bg-orange-50', border: 'border-orange-300', dot: 'bg-orange-400' },
    exportador: { bg: 'bg-red-50', border: 'border-red-300', dot: 'bg-red-400' },
    industria: { bg: 'bg-purple-50', border: 'border-purple-300', dot: 'bg-purple-400' },
};

const cor = computed(() => cores[props.data.user_tipo] || cores.produtor);

const icone = { demand: '📋', offer: '📦', transport: '🚛' }[props.data.type] || '📌';
</script>

<template>
    <div :class="[cor.bg, cor.border]" class="border-2 rounded-xl p-3 shadow-sm min-w-[180px] max-w-[240px] text-xs">
        <Handle type="target" :position="Position.Left" />
        <Handle type="source" :position="Position.Right" />

        <div class="flex items-center gap-1.5 mb-1.5">
            <span>{{ icone }}</span>
            <span :class="cor.dot" class="w-2 h-2 rounded-full"></span>
            <span class="text-[10px] font-medium text-gray-400 uppercase">{{ data.user_tipo }}</span>
        </div>

        <p class="font-semibold text-gray-800 leading-tight">{{ data.label }}</p>
        <p v-if="data.product" class="text-gray-400 mt-1">{{ data.product }}</p>

        <div v-if="data.quantity" class="mt-1 flex items-center gap-2">
            <span class="text-gray-500">Qtd: {{ data.quantity }}</span>
            <span :class="{
                'bg-yellow-100 text-yellow-700': data.status === 'aberta' || data.status === 'disponivel',
                'bg-green-100 text-green-700': data.status === 'aceita' || data.status === 'fechada',
                'bg-gray-100 text-gray-400': data.status === 'finalizada',
                'bg-orange-100 text-orange-700': data.status === 'pendente',
            }" class="px-1.5 py-0.5 rounded-full text-[10px] font-medium">{{ data.status }}</span>
        </div>
    </div>
</template>
