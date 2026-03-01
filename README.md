# 🏍️ MotoGest — Sistema de Gestão de Motos

MVP completo para controle de estoque e vendas de motocicletas.

## Stack
- **Next.js 15** (App Router + API Routes)
- **Tailwind CSS** + componentes customizados (estilo shadcn)
- **Prisma ORM** + **PostgreSQL**
- **Axios** para requisições HTTP

## Como rodar

### 1. Pré-requisitos
- Node.js 18+
- PostgreSQL rodando

### 2. Configurar variáveis de ambiente
```bash
cp .env.example .env
# Edite .env com suas credenciais do PostgreSQL
```

### 3. Instalar dependências
```bash
npm install
```

### 4. Configurar banco de dados
```bash
npx prisma generate       # Gerar client Prisma
npx prisma db push        # Criar tabelas no banco
npx ts-node prisma/seed.ts  # Popular com dados de exemplo (opcional)
```

### 5. Rodar em desenvolvimento
```bash
npm run dev
```

Acesse: http://localhost:3000

---

## Funcionalidades

### 📊 Dashboard
- Receita do mês com comparativo
- Quantidade de vendas
- Motos disponíveis no estoque
- Total de clientes
- Status do estoque (disponíveis/vendidas/reservadas)
- Últimas vendas registradas

### 🏍️ Estoque de Motos
- CRUD completo de motos
- Campos: marca, modelo, ano, cor, chassi (único), custo, preço, KM, status
- Filtros por status e busca por texto
- Margem de lucro visível

### 👥 Clientes
- CRUD completo
- Campos: nome, CPF (único, mascarado), telefone, email, endereço
- Contador de compras por cliente
- Busca inteligente

### 💰 Vendas
- Registro de vendas com vínculo moto+cliente
- Formas de pagamento: Dinheiro, Pix, Cartão, Financiamento
- Desconto e parcelas
- Ao concluir, moto muda status para VENDIDA automaticamente
- Histórico completo de vendas

### 📈 Relatórios
- Receita bruta, custo, lucro e ticket médio
- Gráfico de receita por mês
- Pizza de formas de pagamento
- Ranking de marcas por receita

---

## Estrutura do Projeto

```
├── app/
│   ├── api/
│   │   ├── motos/           # GET, POST, PUT, DELETE
│   │   ├── clientes/        # GET, POST, PUT, DELETE
│   │   ├── vendas/          # GET, POST, PUT
│   │   └── dashboard/       # GET (métricas agregadas)
│   ├── motos/               # Página estoque
│   ├── clientes/            # Página clientes
│   ├── vendas/              # Página vendas
│   ├── relatorios/          # Página relatórios
│   └── page.tsx             # Dashboard
├── components/
│   ├── ui/                  # Button, Input, Select, Badge, Modal
│   ├── Sidebar.tsx
│   └── Topbar.tsx
├── services/
│   └── api.ts               # Axios services (motos, clientes, vendas)
├── lib/
│   ├── prisma.ts            # Singleton Prisma Client
│   └── utils.ts             # cn, formatCurrency, formatDate
└── prisma/
    ├── schema.prisma         # Modelos: Moto, Cliente, Venda
    └── seed.ts              # Dados de exemplo
```

## Modelo de Dados

```prisma
Moto: marca, modelo, ano, cor, chassi*, preco, custo, estoque, status, km
Cliente: nome, cpf*, telefone, email, endereco
Venda: motoId, clienteId, valor, desconto, formaPgto, parcelas, status
```

## Próximos passos (evoluções MVP)

- [ ] Autenticação (NextAuth.js)
- [ ] Upload de fotos das motos
- [ ] Geração de recibo/contrato em PDF
- [ ] Filtro de vendas por período
- [ ] Controle de estoque de peças
- [ ] Notificações (email/WhatsApp)
- [ ] Multi-empresa (tenant)
