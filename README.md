# 📊 Finanças Pro - Dashboard Financeiro Premium

O **Finanças Pro** é um sistema web completo de controle e inteligência financeira desenvolvido com foco em alta usabilidade (UX), interface responsiva integrada a temas escuros (Dark Theme) e relatórios analíticos de alta performance. 

O projeto foi projetado milimetricamente para evitar quebras de layout em diferentes resoluções e níveis de zoom do navegador, utilizando técnicas modernas de CSS Flexbox e Grid.

---

## 🚀 Funcionalidades Principais

### 🏠 1. Visão Geral (Dashboard)
* **Cards de Resumo:** Monitoramento em tempo real do Saldo Livre Corrente, Total Guardado (Investimentos) e Dívidas Pendentes.
* **Gráficos Interativos:** Balanço mensal entre Entradas vs. Saídas (alternável entre Barras e Linhas) e distribuição de Despesas por Categoria utilizando a biblioteca **Chart.js**.
* **Feed Dinâmico:** Lista compacta de últimas transações e alertas visuais de contas com vencimento próximo.

### 💸 2. Gerenciamento de Despesas e Receitas
* **Interface Fluid (Slide-over):** Cadastro de novas movimentações através de uma gaveta lateral que desliza na tela sem necessidade de recarregar a página.
* **Automação de Recorrência:** Suporte para marcação de despesas fixas ou variáveis com travas de repetição mensal/semanal (ideal para assinaturas como Netflix/Spotify).
* **Controle Operacional:** Barra de pesquisa em tempo real por descrição, filtros rápidos por tipo, marcação de conciliação bancária manual individual e suporte para exclusão em lote (Bulk Actions).
* **Métricas Locais:** Exibição da Taxa de Poupança do mês (%) e Média Diária de Gastos.

### 💳 3. Cartões e Parcelas
* **Visão de Crédito:** Interface estilizada imitando cartões físicos com cores personalizadas, exibição de limite comprometido e alertas de fechamento/melhor dia de compra.
* **Automação de Parcelamento:** Lançamento de compras divididas com cálculo prévio automático e projeção de faturamento futuro para os meses subsequentes.
* **Ações Avançadas:** Amortização/antecipação de parcelas futuras em lote (estilo Nubank) com aviso de desconto através de **Modais de Confirmação Dark Premium**.

### 📉 4. Dívidas e Empréstimos
* **Detalhamento de Balanço:** Desmonte técnico de parcelas diferenciando o valor real de Amortização (dívida seca) do valor pago em Juros/Taxas.
* **Termômetro de Risco:** Indicador de Índice de Endividamento Geral baseado no patrimônio e cálculo de Custo Efetivo Total (CET).
* **Fluxo de Caixa:** Linha do tempo horizontal com previsão de liberação de renda futura conforme os contratos chegam ao fim.

### 📈 5. Investimentos
* **Alocação de Ativos:** Gráfico de rosca para divisão de patrimônio por classes (Renda Fixa, Ações, FIIs, Cripto).
* **Evolução Patrimonial:** Gráfico de linha histórico focado no crescimento de patrimônio a longo prazo.

---

## 🛠️ Tecnologias Utilizadas (Stack)

* **Backend:** PHP (Arquitetura modular estruturada, controle de sessões e segurança).
* **Frontend:** HTML5 estrutural, CSS3 Avançado (Variáveis nativas, Flexbox, Grid Layout, Animações e Design Responsivo).
* **Interatividade & Gráficos:** JavaScript Moderno (Vanilla JS) & [Chart.js Library](https://www.chartjs.org/).
* **Banco de Dados:** Pronto para integração estruturada via SQL (MySQL / Oracle / PostgreSQL).

---

## 📦 Como Executar o Projeto Localmente

### Pré-requisitos
Você precisará de um ambiente de servidor local que execute PHP. Recomendo o **XAMPP**, **Laragon** ou **WampServer**.

1.  **Clone o repositório:**
    ```bash
    git clone [https://github.com/SEU_USUARIO/financas-pro.git](https://github.com/Jonatas-Cavalcante/financas-pro.git)
    ```
2.  **Mova o projeto** para a pasta de arquivos do seu servidor local (ex: `C:/xampp/htdocs/` no XAMPP ou `C:/laragon/www/` no Laragon).
3.  **Inicie os serviços** de Apache (e MySQL se houver banco) no painel do seu servidor.
4.  Abra o navegador e acesse:
    ```text
    http://localhost/financas-pro/index.php
    ```

---

## 🎨 Padrões de Design
* **Typography:** Segoe UI, San-Francisco, Clean Tech.
* **Color Palette:**
    * Fundo Ultra Dark: `#0f172a`
    * Cards & Componentes: `#1e293b`
    * Bordas & Grades: `#334155`
    * Destaques e Azul Cyber: `#38bdf8`
    * Sucess/Verde Neon: `#10b981`
    * Danger/Vermelho: `#ef4444`

---
Developed by [Jônatas Cavalcante e Souza](Jonatas-Cavalcante) 🚀