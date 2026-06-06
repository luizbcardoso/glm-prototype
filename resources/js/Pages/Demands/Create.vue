<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';

const form = useForm({
    product_id: '', quantidade: '', preco_max: '', data_fim: '', descricao: '',
});

const produtos = [
    { id: 1, name: 'Arroz' }, { id: 2, name: 'Soja' }, { id: 3, name: 'Milho' },
    { id: 4, name: 'Trigo' }, { id: 5, name: 'Boi Gordo' }, { id: 6, name: 'Suíno' },
    { id: 7, name: 'Frango' }, { id: 8, name: 'Leite' },
];

function submit() {
    form.post('/api/demands', {
        preserveScroll: true,
        onSuccess: () => { form.reset(); window.location.href = '/demands'; },
    });
}
</script>

<template>
    <Head title="Nova Demanda" />

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4">
            <h1 class="text-2xl font-bold mb-6">Nova Demanda</h1>
            <form @submit.prevent="submit" class="bg-white rounded-xl border p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Produto</label>
                    <select v-model="form.product_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <option value="">Selecione...</option>
                        <option v-for="p in produtos" :key="p.id" :value="p.id">{{ p.name }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantidade</label>
                    <input v-model="form.quantidade" type="number" step="0.01" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Ex: 100" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Preço máximo (R$)</label>
                    <input v-model="form.preco_max" type="number" step="0.01" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Ex: 8500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data limite</label>
                    <input v-model="form.data_fim" type="date" class="w-full border rounded-lg px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                    <textarea v-model="form.descricao" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Informações adicionais..."></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-blue-700 disabled:opacity-50">
                        {{ form.processing ? 'Salvando...' : 'Criar Demanda' }}
                    </button>
                    <Link href="/demands" class="text-gray-500 text-sm py-2 hover:text-gray-700">Cancelar</Link>
                </div>
            </form>
        </div>
    </div>
</template>
