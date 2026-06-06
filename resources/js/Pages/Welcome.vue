<script setup>
import { usePage, Head, Link } from '@inertiajs/vue3';

defineProps({
    insights: Object,
});

const canLogin = usePage().props.canLogin ?? true;
</script>

<template>
    <Head title="GLM - Grão, Lavoura e Mercado" />

    <div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50">
        <!-- Navbar -->
        <nav class="border-b border-green-100 bg-white/80 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
                <div class="text-2xl font-bold text-green-800">
                    <span class="text-green-600">GLM</span>
                    <span class="text-sm font-normal text-gray-500 ml-2">Grão, Lavoura e Mercado</span>
                </div>
                <div class="flex gap-3">
                    <Link href="/login" class="px-4 py-2 text-sm text-gray-600 hover:text-green-700">Entrar</Link>
                    <Link href="/register" class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">Cadastrar</Link>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <section class="max-w-5xl mx-auto px-4 py-20 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">
                Conectando quem produz<br/>
                <span class="text-green-600">com quem precisa</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-8">
                A plataforma que une produtores, cooperativas, transportadores e indústria 
                em um grau interativo de ofertas e demandas. Simples, rápido e visual.
            </p>
            <Link href="/register" class="inline-block px-8 py-3 bg-green-600 text-white rounded-xl text-lg font-medium hover:bg-green-700 shadow-lg">
                Começar agora
            </Link>
        </section>

        <!-- Insights ao vivo -->
        <section v-if="insights" class="max-w-5xl mx-auto px-4 py-12">
            <h2 class="text-2xl font-bold text-center mb-8">O que está acontecendo no agro</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                    <p class="text-3xl font-bold text-green-600">{{ insights.total_demandas_abertas }}</p>
                    <p class="text-sm text-gray-500 mt-1">Demandas abertas no sistema</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                    <p class="text-3xl font-bold text-blue-600">{{ insights.top_produtos?.length || 0 }}</p>
                    <p class="text-sm text-gray-500 mt-1">Produtos em negociação</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                    <p class="text-3xl font-bold text-orange-600">RS + SC + PR</p>
                    <p class="text-sm text-gray-500 mt-1">Região de atuação</p>
                </div>
            </div>

            <!-- Top produtos -->
            <div v-if="insights.top_produtos?.length" class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold mb-4">Produtos mais demandados</h3>
                <div class="space-y-3">
                    <div v-for="p in insights.top_produtos" :key="p.produto"
                         class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <span class="font-medium">{{ p.produto }}</span>
                        <span class="text-sm text-gray-500">{{ p.demandas }} demandas · {{ p.volume }} {{ p.unidade }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-gray-200 mt-20 py-8 text-center text-sm text-gray-400">
            GLM — Grão, Lavoura e Mercado
        </footer>
    </div>
</template>
