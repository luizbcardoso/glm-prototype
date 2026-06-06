# GLM — Grão, Lavoura e Mercado

Plataforma visual de matchmaking agroindustrial baseada em grafos.

## Stack

- **Backend:** Laravel 11 (PHP 8.3)
- **Frontend:** Inertia.js + Vue 3 + Tailwind CSS
- **Grafo:** VueFlow
- **Banco:** PostgreSQL 16
- **Cache:** Redis
- **Auth:** Laravel Breeze + Sanctum
- **Deploy:** Docker Compose

## História de Demonstração

O seeder cria um cenário realista:

1. **Cooperativa Sul-Rio-Grandense (CSRG)** demanda 100 toneladas de arroz
2. **Produtor João** já ofertou 30t (match aceito)
3. **Produtora Maria** já ofertou 40t (match aceito)
4. **Demanda restante:** 30 toneladas — abertas para novos produtores
5. **Transportadora RodoAgro** já alocada para levar as 70t contratadas até a indústria
6. **Indústria Beneficiamento Sul** demanda 200t para processamento
7. **Exportadora GlobalGrain** demanda 500t para exportação

### Como testar

Entre como produtor (`agricultor@glm.com.br / password`) e crie uma oferta de 30 toneladas de arroz a R$ 8.000. O sistema vai sugerir a demanda da CSRG. Aceite o match e veja o grafo se fechar.

## Setup rápido

```bash
# Subir ambiente
docker-compose up -d

# Instalar dependências PHP
docker exec glm-app composer install

# Configurar .env
cp .env.example .env
docker exec glm-app php artisan key:generate

# Rodar migrations + seeders
docker exec glm-app php artisan migrate --seed

# Compilar assets
docker exec glm-app npm run build

# Acessar
http://localhost:8080
```

## Estrutura

```
app/
├── Models/        # User, Product, Demand, Offer, Connection, Message
├── Services/      # MatchingService, TransportOptimizer, RecommendationEngine
├── Http/Controllers/  # Demand, Offer, Connection, Graph, Suggestion, Message
database/
├── migrations/    # 6 migrations
└── seeders/       # DemoSyntheticSeeder
resources/js/
├── Pages/         # Welcome, Dashboard, Demands/, Offers/, Graph/, Producer/
└── Components/    # GraphNode
routes/
├── api.php        # REST endpoints
└── web.php        # Inertia pages
```
