<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Demand;
use App\Models\Offer;
use App\Models\Connection;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSyntheticSeeder extends Seeder
{
    private array $produtos = [
        ['name' => 'Arroz', 'unidade' => 'toneladas', 'categoria' => 'grãos'],
        ['name' => 'Soja', 'unidade' => 'toneladas', 'categoria' => 'grãos'],
        ['name' => 'Milho', 'unidade' => 'sacas', 'categoria' => 'grãos'],
        ['name' => 'Trigo', 'unidade' => 'toneladas', 'categoria' => 'grãos'],
        ['name' => 'Boi Gordo', 'unidade' => 'cabeças', 'categoria' => 'pecuária'],
        ['name' => 'Suíno', 'unidade' => 'cabeças', 'categoria' => 'pecuária'],
        ['name' => 'Frango', 'unidade' => 'toneladas', 'categoria' => 'pecuária'],
        ['name' => 'Leite', 'unidade' => 'litros', 'categoria' => 'pecuária'],
    ];

    public function run(): void
    {
        // ===== PRODUTOS =====
        foreach ($this->produtos as $p) {
            Product::firstOrCreate(
                ['name' => $p['name']],
                $p
            );
        }
        $arroz = Product::where('name', 'Arroz')->first();

        // ===== HISTÓRIA DE DEMO =====

        // --- ATOR 1: Cooperativa Sul-Rio-Grandense (CSRG) ---
        $csrg = User::create([
            'name' => 'Cooperativa Sul-Rio-Grandense',
            'email' => 'csrg@cooperativa.com.br',
            'password' => bcrypt('password'),
            'tipo' => 'cooperativa',
            'documento' => '12.345.678/0001-90',
            'telefone' => '(55) 3221-4000',
            'endereco' => 'Rua dos Andradas, 1200, Santa Maria - RS',
        ]);

        // Demanda: 100 toneladas de arroz
        $demandaCsrg = Demand::create([
            'user_id' => $csrg->id,
            'product_id' => $arroz->id,
            'quantidade' => 100,
            'preco_max' => 8500.00,
            'quantidade_remanescente' => 100,
            'status' => 'aberta',
            'descricao' => 'Demanda para exportação de arroz beneficiado. Necessário arroz tipo 1, safra atual.',
        ]);

        // --- ATOR 2: Produtor João (já ofertou 30 toneladas) ---
        $joao = User::create([
            'name' => 'João da Silva',
            'email' => 'joao.silva@produtor.com.br',
            'password' => bcrypt('password'),
            'tipo' => 'produtor',
            'documento' => '123.456.789-00',
            'telefone' => '(55) 99981-1234',
            'endereco' => 'Estrada do Arroz, Km 15, Cachoeira do Sul - RS',
        ]);

        $ofertaJoao = Offer::create([
            'user_id' => $joao->id,
            'product_id' => $arroz->id,
            'quantidade' => 30,
            'preco_min' => 7900.00,
            'quantidade_disponivel' => 0,
            'localizacao' => 'Cachoeira do Sul - RS',
            'status' => 'fechada',
            'descricao' => 'Arroz agulhinha tipo 1, safra 2025/2026.',
        ]);

        // --- ATOR 3: Produtora Maria (já ofertou 40 toneladas) ---
        $maria = User::create([
            'name' => 'Maria de Oliveira',
            'email' => 'maria.oliveira@produtor.com.br',
            'password' => bcrypt('password'),
            'tipo' => 'produtor',
            'documento' => '987.654.321-00',
            'telefone' => '(55) 99982-5678',
            'endereco' => 'Linha Sete, 200, Santa Maria - RS',
        ]);

        $ofertaMaria = Offer::create([
            'user_id' => $maria->id,
            'product_id' => $arroz->id,
            'quantidade' => 40,
            'preco_min' => 8100.00,
            'quantidade_disponivel' => 0,
            'localizacao' => 'Santa Maria - RS',
            'status' => 'fechada',
            'descricao' => 'Arroz orgânico certificado, tipo 1.',
        ]);

        // --- Conexões existentes (já aceitas) ---
        $connJoao = Connection::create([
            'demand_id' => $demandaCsrg->id,
            'offer_id' => $ofertaJoao->id,
            'demand_user_id' => $csrg->id,
            'offer_user_id' => $joao->id,
            'product_id' => $arroz->id,
            'quantidade_fechada' => 30,
            'preco_fechado' => 8000.00,
            'status' => 'aceita',
        ]);

        $connMaria = Connection::create([
            'demand_id' => $demandaCsrg->id,
            'offer_id' => $ofertaMaria->id,
            'demand_user_id' => $csrg->id,
            'offer_user_id' => $maria->id,
            'product_id' => $arroz->id,
            'quantidade_fechada' => 40,
            'preco_fechado' => 8200.00,
            'status' => 'aceita',
        ]);

        // Atualizar demanda: 100 - 30 - 40 = 30 remanescente
        $demandaCsrg->update([
            'quantidade_remanescente' => 30,
            'status' => 'negociando',
        ]);

        // --- ATOR 4: Transportadora RodoAgro ---
        $rodoagro = User::create([
            'name' => 'Transportadora RodoAgro Ltda',
            'email' => 'contato@rodoagro.com.br',
            'password' => bcrypt('password'),
            'tipo' => 'transportador',
            'documento' => '98.765.432/0001-10',
            'telefone' => '(55) 3222-5050',
            'endereco' => 'BR 287, Km 300, Santa Maria - RS',
        ]);

        // Transportador alocado nas conexões existentes
        $connJoao->update(['transportador_id' => $rodoagro->id, 'frete_valor' => 3500.00]);
        $connMaria->update(['transportador_id' => $rodoagro->id, 'frete_valor' => 4200.00]);

        // --- ATOR 5: Indústria Beneficiamento Sul ---
        $industria = User::create([
            'name' => 'Beneficiamento Sul S.A.',
            'email' => 'compras@beneficiamentosul.com.br',
            'password' => bcrypt('password'),
            'tipo' => 'industria',
            'documento' => '11.222.333/0001-44',
            'telefone' => '(51) 3333-1000',
            'endereco' => 'Av. Industrial, 500, Porto Alegre - RS',
        ]);

        // Indústria demanda arroz beneficiado da CSRG
        $demandaIndustria = Demand::create([
            'user_id' => $industria->id,
            'product_id' => $arroz->id,
            'quantidade' => 200,
            'preco_max' => 9500.00,
            'quantidade_remanescente' => 200,
            'status' => 'aberta',
            'descricao' => 'Arroz beneficiado para empacotamento. Entregas mensais de 50 toneladas.',
        ]);

        // --- ATOR 6: Exportadora GlobalGrain ---
        $globalgrain = User::create([
            'name' => 'GlobalGrain Exportações Ltda',
            'email' => 'trade@globalgrain.com.br',
            'password' => bcrypt('password'),
            'tipo' => 'exportador',
            'documento' => '55.666.777/0001-88',
            'telefone' => '(51) 3221-7000',
            'endereco' => 'Av. Mauá, 800, Porto Alegre - RS',
        ]);

        $demandaGlobal = Demand::create([
            'user_id' => $globalgrain->id,
            'product_id' => $arroz->id,
            'quantidade' => 500,
            'preco_max' => 10200.00,
            'quantidade_remanescente' => 500,
            'status' => 'aberta',
            'descricao' => 'Arroz beneficiado para exportação à Europa. Certificação ISO necessária.',
        ]);

        // --- Mensagens demo ---
        Message::create([
            'connection_id' => $connJoao->id,
            'user_id' => $joao->id,
            'texto' => 'Bom dia! Tenho 30 toneladas de arroz agulhinha tipo 1 disponíveis.',
        ]);
        Message::create([
            'connection_id' => $connJoao->id,
            'user_id' => $csrg->id,
            'texto' => 'Olá João, temos interesse. O preço de R$ 8.000/tonelada está dentro do orçamento. Fechamos?',
        ]);
        Message::create([
            'connection_id' => $connJoao->id,
            'user_id' => $joao->id,
            'texto' => 'Fechado! Pode emitir o contrato.',
        ]);

        Message::create([
            'connection_id' => $connMaria->id,
            'user_id' => $maria->id,
            'texto' => 'Prezados, oferto 40 toneladas de arroz orgânico certificado.',
        ]);
        Message::create([
            'connection_id' => $connMaria->id,
            'user_id' => $csrg->id,
            'texto' => 'Excelente! O arroz orgânico tem boa saída. Fechamos a R$ 8.200?',
        ]);
        Message::create([
            'connection_id' => $connMaria->id,
            'user_id' => $maria->id,
            'texto' => 'Combinado!',
        ]);

        $this->command->info('✅ Dados de demonstração criados com sucesso!');
        $this->command->info('📊 CSRG precisa de 100t de arroz. Suprido: 30t (João) + 40t (Maria) = 70t. RESTAM: 30t');
        $this->command->info('👤 Produtor de teste: agricultor@glm.com.br / password');
    }
}
