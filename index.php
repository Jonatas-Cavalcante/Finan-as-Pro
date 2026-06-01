<?php
session_start();

// Se a sessão não existir, barra o usuário e joga direto para o login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Se o usuário estiver logado, puxa os saldos consolidados do banco
require_once 'controle_saldos.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finanças Pro - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-topo">
            <div class="usuario-info">
                <span class="avatar">👤</span>
                <div>
                    <h4><?= htmlspecialchars($_SESSION['usuario_nome']) ?></h4>
                    <p>@<?= htmlspecialchars($_SESSION['usuario_username']) ?></p>
                </div>
            </div>
            <div class="saldo-rapido">
                <span>SALDO GERAL ATUAL</span>
                <h3>R$ <?= number_format($saldo_livre, 2, ',', '.') ?></h3>
            </div>
        </div>

        <nav class="sidebar-menu">
            <button class="btn-menu active" onclick="mudarAba(event, 'aba-dashboard')">🏠 Visão Geral</button>
            <button class="btn-menu" onclick="mudarAba(event, 'aba-movimentacoes')">💸 Despesas e Receitas</button>
            <button class="btn-menu" onclick="mudarAba(event, 'aba-cartoes')">💳 Cartões e Parcelas</button>
            <button class="btn-menu" onclick="mudarAba(event, 'aba-dividas')">📉 Dívidas e Empréstimos</button>
            <button class="btn-menu" onclick="mudarAba(event, 'aba-investimentos')">📈 Investimentos</button>
            <button class="btn-menu" onclick="mudarAba(event, 'aba-metas')">🎯 Metas e Objetivos</button>
        </nav>

        <div class="sidebar-rodape">
            <button class="btn-menu" onclick="mudarAba(event, 'aba-config')">⚙️ Configurações</button>
            <button class="btn-menu" onclick="mudarAba(event, 'aba-backup')">💾 Importar / Exportar</button>
            <a href="logout.php" class="btn-sair">🚪 Sair do Sistema</a>
        </div>
    </aside>

    <div class="wrapper-conteudo">
        
        <header class="topo-global">
            <div class="titulo-pagina" id="nome-pagina-atual">🏠 Visão Geral (Dashboard)</div>
            <div class="data-atual"><?= date('d/m/Y') ?></div>
        </header>

        <main class="container-interno">
            
            <section id="aba-dashboard" class="conteudo-aba active">
                <div class="cards-resumo">
                    <div class="card card-saldo">
                        <h3>Saldo Livre Corrente</h3>
                        <div class="valor text-verde">R$ <?= number_format($saldo_livre, 2, ',', '.') ?></div>
                    </div>
                    <div class="card card-investido">
                        <h3>Total Guardado</h3>
                        <div class="valor text-azul">R$ <?= number_format($total_investido, 2, ',', '.') ?></div>
                    </div>
                    <div class="card card-dividas">
                        <h3>Dívidas Pendentes</h3>
                        <div class="valor text-vermelho">R$ <?= number_format($total_dividas, 2, ',', '.') ?></div>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                <div class="grid-graficos">
                    <div class="card-grafico">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <h3 id="titulo-grafico-principal" style="margin-bottom: 0;">📊 Entradas vs. Saídas</h3>
                            <div style="display: flex; gap: 8px;">
                                <button onclick="alternarGraficoPrincipal('barras')" style="background: #334155; border: none; color: #fff; padding: 4px 10px; font-size: 11px; border-radius: 4px; cursor: pointer; font-weight: bold;">Comparativo</button>
                                <button onclick="alternarGraficoPrincipal('linhas')" style="background: #334155; border: none; color: #fff; padding: 4px 10px; font-size: 11px; border-radius: 4px; cursor: pointer; font-weight: bold;">Evolução</button>
                            </div>
                        </div>
                        <div class="canvas-container">
                            <canvas id="graficoPrincipal"></canvas>
                        </div>
                    </div>

                    <div class="card-grafico">
                        <h3>🍕 Despesas por Categoria</h3>
                        <div class="canvas-container">
                            <canvas id="graficoCategorias"></canvas>
                        </div>
                    </div>
                </div>

                <div class="grid-home-inferior">
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div class="card-grafico">
                            <h3>📋 Últimas Transações</h3>
                            <div class="lista-transacoes">
                                <div class="item-transacao">
                                    <div class="transacao-info">
                                        <span class="transacao-icone">🛒</span>
                                        <div class="transacao-detalhe">
                                            <h4>Supermercado Guanabara</h4>
                                            <span>01/06/2026 • Débito</span>
                                        </div>
                                    </div>
                                    <div class="transacao-valor text-vermelho">- R$ 184,50</div>
                                </div>
                                <div class="item-transacao">
                                    <div class="transacao-info">
                                        <span class="transacao-icone">💰</span>
                                        <div class="transacao-detalhe">
                                            <h4>Salário Mensal</h4>
                                            <span>31/05/2026 • PIX</span>
                                        </div>
                                    </div>
                                    <div class="transacao-valor text-verde">+ R$ 4.500,00</div>
                                </div>
                                <div class="item-transacao">
                                    <div class="transacao-info">
                                        <span class="transacao-icone">🍔</span>
                                        <div class="transacao-detalhe">
                                            <h4>Burger King</h4>
                                            <span>29/05/2026 • Crédito</span>
                                        </div>
                                    </div>
                                    <div class="transacao-valor text-vermelho">- R$ 45,90</div>
                                </div>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>📈 Evolução de Reservas</h3>
                            <div class="canvas-container" style="height: 200px;">
                                <canvas id="graficoEvolucaoMensal"></canvas>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div class="card-grafico">
                            <h3>⚠️ Próximos Vencimentos</h3>
                            <div class="lista-alertas">
                                <div class="card-alerta">
                                    <div class="alerta-info">
                                        <h4>Internet Fibra</h4>
                                        <span>Vence em 3 dias</span>
                                    </div>
                                    <div class="alerta-valor">R$ 120,00</div>
                                </div>
                                <div class="card-alerta">
                                    <div class="alerta-info">
                                        <h4>Fatura Cartão Inter</h4>
                                        <span class="text-vermelho-suave">Vence Amanhã</span>
                                    </div>
                                    <div class="alerta-valor">R$ 840,20</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="aba-movimentacoes" class="conteudo-aba">
                <div class="cards-resumo">
                    <div class="card card-saldo">
                        <h3>Taxa de Poupança (Mês)</h3>
                        <div class="valor text-verde">25% guardado</div>
                    </div>
                    <div class="card card-investido">
                        <h3>Média Diária de Gastos</h3>
                        <div class="valor text-azul">R$ 45,00 / dia</div>
                    </div>
                    <div class="card card-dividas">
                        <h3>Balanço Mensal Isolado</h3>
                        <div class="valor text-verde">+ R$ 1.400,00</div>
                    </div>
                </div>

                <div class="grid-graficos">
                    <div class="card-grafico" style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="barra-ferramentas-tabela">
                            <input type="text" id="pesquisa-transacao" placeholder="🔍 Buscar por descrição..." onkeyup="filtrarTabelaDescricao()">
                            
                            <div class="filtros-rapidos">
                                <button class="btn-filtro active" onclick="filtrarTipo('Todos')">Todos</button>
                                <button class="btn-filtro" onclick="filtrarTipo('Receita')">Receitas</button>
                                <button class="btn-filtro" onclick="filtrarTipo('Despesa')">Despesas</button>
                                <button class="btn-filtro" onclick="alternarVisaoCalendario()">📅 Calendário</button>
                            </div>
                        </div>

                        <div id="bloco-acoes-massa" style="display: none; background: #0f172a; padding: 10px; border-radius: 6px; border: 1px solid #334155; justify-content: space-between; align-items: center;">
                            <span id="qtd-selecionados" style="font-size: 13px; color: #94a3b8;">0 itens selecionados</span>
                            <button onclick="executarAcaoMassa('excluir')" style="background: #ef4444; color:#fff; border:none; padding:5px 10px; border-radius:4px; font-size:12px; font-weight:bold; cursor:pointer;">🗑️ Excluir</button>
                        </div>

                        <div style="overflow-x: auto; flex: 1;">
                            <table class="tabela-financeira" id="tabela-movimentacoes">
                               <thead>
                                   <tr>
                                       <th width="40"><input type="checkbox" onclick="marcarTodosCheckboxes(this)"></th>
                                       <th width="40">Conc.</th>
                                       <th>Descrição</th>
                                       <th>Categoria</th>
                                       <th class="coluna-ordenavel" onclick="ordenarTabela('metodo')">Método/Conta <span>↕</span></th>
                                       <th class="coluna-ordenavel" onclick="ordenarTabela('data')">Data <span>↕</span></th>
                                       <th>Tipo</th>
                                       <th class="coluna-ordenavel" onclick="ordenarTabela('valor')" style="text-align: right;">Valor <span>↕</span></th>
                                       <th width="80" style="text-align: center;">Ações</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr class="linha-registro" data-tipo="Despesa">
                                       <td><input type="checkbox" class="check-item-tabela" onclick="atualizarContadorMassa()"></td>
                                       <td><span class="visto-conciliacao" onclick="alternarConciliacao(this)">⬜</span></td>
                                       <td><span class="tags-tabela">#mercado</span> Supermercado Guanabara</td>
                                       <td>🛒 Alimentação</td>
                                       <td>Cartão Inter</td>
                                       <td>01/06/2026</td>
                                       <td><span class="badge badge-variavel">Variável</span></td>
                                       <td class="text-vermelho" style="text-align: right; font-weight: bold;">- R$ 184,50</td>
                                       <td style="text-align: center;">
                                           <button class="btn-acao-tabela" title="Editar">✏️</button>
                                           <button class="btn-acao-tabela" title="Excluir">🗑️</button>
                                       </td>
                                   </tr>
                                   <tr class="linha-registro" data-tipo="Receita">
                                       <td><input type="checkbox" class="check-item-tabela" onclick="atualizarContadorMassa()"></td>
                                       <td><span class="visto-conciliacao verificado" onclick="alternarConciliacao(this)">✅</span></td>
                                       <td><span class="tags-tabela">#mensal</span> Salário Mensal</td>
                                       <td>💼 Salário</td>
                                       <td>Nubank</td>
                                       <td>31/05/2026</td>
                                       <td><span class="badge badge-fixa">Fixa</span></td>
                                       <td class="text-verde" style="text-align: right; font-weight: bold;">+ R$ 4.500,00</td>
                                       <td style="text-align: center;">
                                           <button class="btn-acao-tabela" title="Editar">✏️</button>
                                           <button class="btn-acao-tabela" title="Excluir">🗑️</button>
                                       </td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>

                        <div class="rodape-tabela-paginacao">
                            <span>Exibindo 2 de 2 transações</span>
                            <div class="botoes-paginacao">
                                <button class="btn-pag active">1</button>
                                <button class="btn-pag">2</button>
                                <button class="btn-pag">></button>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-acao-rapida btn-verde-bg" onclick="abrirGavetaLateral('Receita')">🟢 Nova Receita</button>
                            <button class="btn-acao-rapida btn-vermelho-bg" onclick="abrirGavetaLateral('Despesa')">🔴 Nova Despesa</button>
                        </div>

                        <div class="card-grafico">
                            <h3>💰 Resumo Estatístico do Mês</h3>
                            <div class="lista-transacoes" style="margin-top: 15px; gap: 8px;">
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px;">
                                    <span style="font-size:13px; color:#94a3b8;">Total Entradas</span>
                                    <span class="text-verde" style="font-weight:bold;">R$ 4.500,00</span>
                                </div>
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px;">
                                    <span style="font-size:13px; color:#94a3b8;">Total Saídas</span>
                                    <span class="text-vermelho" style="font-weight:bold;">R$ 3.100,00</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>🎯 Limite de Gastos do Mês</h3>
                            <div style="margin-top: 12px;">
                                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #94a3b8; margin-bottom: 6px;">
                                    <span>Consumido: 77%</span>
                                    <span>R$ 3.100,00 / R$ 4.000,00</span>
                                </div>
                                <div class="barra-progresso-container">
                                    <div class="barra-progresso-preenchimento" style="width: 77%; background-color: #ef4444;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>🏷️ Categorias Rápidas</h3>
                            <div class="lista-categorias-vert">
                                <button onclick="filtrarPorCategoria('Alimentacao')"><span>🛒 Alimentação</span> <strong>R$ 184,50</strong></button>
                                <button onclick="filtrarPorCategoria('Salario')"><span>💼 Salário</span> <strong>R$ 4.500,00</strong></button>
                                <button onclick="filtrarPorCategoria('Lazer')"><span>🍔 Lazer</span> <strong>R$ 45,90</strong></button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="aba-cartoes" class="conteudo-aba">
                <div class="cards-resumo" id="container-mini-cartoes">

                    <div class="card" style="border-left: 5px solid #820ad1; background: linear-gradient(135deg, #1e293b 0%, #4c1d95 100%);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <h3>💜 Nubank MasterCard</h3>
                            <button onclick="pagarFaturaAutomatica('Nubank', 1250.00)" class="btn-pagar-fatura" title="Quitar fatura e gerar despesa">Pagar Fatura</button>
                        </div>
                        <div class="valor" style="margin-top: 10px; font-size: 20px;">R$ 1.250,00 <span style="font-size:12px; color:#94a3b8; font-weight:normal;">utilizado</span></div>
                        <div style="font-size: 12px; color: #94a3b8; margin-top: 8px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 5px;">
                            <span>Limite: R$ 5.000,00</span>
                            <span>Fechamento: Dia 03 • Vencimento: Dia 10</span>
                        </div>
                    </div>

                    <!-- Card Inter -->
                    <div class="card" style="border-left: 5px solid #ff7a00; background: linear-gradient(135deg, #1e293b 0%, #7c2d12 100%);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <h3>🧡 Banco Inter</h3>
                            <button onclick="pagarFaturaAutomatica('Inter', 450.00)" class="btn-pagar-fatura" title="Quitar fatura e gerar despesa">Pagar Fatura</button>
                        </div>
                        <div class="valor" style="margin-top: 10px; font-size: 20px;">R$ 450,00 <span style="font-size:12px; color:#94a3b8; font-weight:normal;">utilizado</span></div>
                        <div style="font-size: 12px; color: #94a3b8; margin-top: 8px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 5px;">
                            <span>Limite: R$ 3.500,00</span>
                            <span>Fechamento: Dia 28 • Vencimento: Dia 05</span>
                        </div>
                    </div>
                </div>

                <div class="grid-graficos">
                    <!-- COLUNA DA ESQUERDA (MAIOR): LISTA DE PARCELAMENTOS ATIVOS -->
                    <div class="card-grafico" style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="barra-ferramentas-tabela">
                            <h3 style="margin-bottom: 0; color: #f8fafc;">💳 Compras Parceladas Ativas</h3>
                            <div class="filtros-rapidos">
                                <button class="btn-filtro active" onclick="filtrarCartao('Todos')">Todos os Cartões</button>
                                <button class="btn-filtro" onclick="filtrarCartao('Nubank')">Nubank</button>
                                <button class="btn-filtro" onclick="filtrarCartao('Inter')">Inter</button>
                            </div>
                        </div>

                        <div style="overflow-x: auto; flex: 1;">
                            <table class="tabela-financeira" id="tabela-parcelas">
                                <thead>
                                    <tr>
                                        <th width="40">Conc.</th>
                                        <th>Descrição / Gasto</th>
                                        <th>Cartão</th>
                                        <th style="text-align: center;">Progresso</th>
                                        <th style="text-align: right;">Valor Parcela</th>
                                        <th style="text-align: right;">Saldo Devedor</th>
                                        <th width="100" style="text-align: center;">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="linha-registro" data-cartao="Nubank">
                                        <td><span class="visto-conciliacao" onclick="alternarConciliacao(this)">⬜</span></td>
                                        <td><span class="tags-tabela">#tecnologia</span> Notebook Gamer Dell</td>
                                        <td>💜 Nubank</td>
                                        <td style="text-align: center;"><span class="badge badge-variavel">03 / 12</span></td>
                                        <td class="text-vermelho" style="text-align: right; font-weight: bold;">- R$ 100,00</td>
                                        <td style="text-align: right; color: #94a3b8;">R$ 900,00</td>
                                        <td style="text-align: center;">
                                            <div class="wrapper-acoes-tabela">
                                                <button class="btn-acao-tabela btn-antecipar" onclick="anteciparParcelasLote('Notebook Gamer Dell')" title="⚡ Antecipar parcelas">⚡</button>
                                                <button class="btn-acao-tabela btn-editar" onclick="editarParcelamento('Notebook Gamer Dell')" title="✏️ Editar lançamento">✏️</button>
                                                <button class="btn-acao-tabela btn-excluir" onclick="excluirParcelamento('Notebook Gamer Dell')" title="🗑️ Excluir parcelamento">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="linha-registro" data-cartao="Inter">
                                        <td><span class="visto-conciliacao verificado" onclick="alternarConciliacao(this)">✅</span></td>
                                        <td><span class="tags-tabela">#automotivo</span> Pneus Novos Carro</td>
                                        <td>🧡 Inter</td>
                                        <td style="text-align: center;"><span class="badge badge-fixa" style="background-color: rgba(245, 158, 11, 0.15); color: #f59e0b;">02 / 06</span></td>
                                        <td class="text-vermelho" style="text-align: right; font-weight: bold;">- R$ 150,00</td>
                                        <td style="text-align: right; color: #94a3b8;">R$ 600,00</td>
                                        <td style="text-align: center;">
                                            <div class="wrapper-acoes-tabela">
                                                <button class="btn-acao-tabela btn-antecipar" onclick="anteciparParcelasLote('Pneus Novos Carro')" title="⚡ Antecipar parcelas">⚡</button>
                                                <button class="btn-acao-tabela btn-editar" onclick="editarParcelamento('Pneus Novos Carro')" title="✏️ Editar lançamento">✏️</button>
                                                <button class="btn-acao-tabela btn-excluir" onclick="excluirParcelamento('Pneus Novos Carro')" title="🗑️ Excluir parcelamento">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- COLUNA DA DIREITA (MENOR) -->
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-acao-rapida btn-azul-bg" style="background-color: #38bdf8;" onclick="abrirGavetaCartao('Compra')">💳 Nova Compra</button>
                            <button class="btn-acao-rapida" style="background-color: #475569;" onclick="abrirGavetaCartao('Cartao')">➕ Adicionar Cartão</button>
                        </div>

                        <div class="card-grafico">
                            <h3>📉 Comprometimento de Crédito</h3>
                            <div style="margin-top: 12px;">
                                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #94a3b8; margin-bottom: 6px;">
                                    <span>Total Parcelado Devedor</span>
                                    <span style="color: #f87171; font-weight: bold;">R$ 1.500,00</span>
                                </div>
                                <div class="barra-progresso-container">
                                    <div class="barra-progresso-preenchimento" style="width: 35%; background-color: #f59e0b;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>📅 Projeção de Faturas Futuras</h3>
                            <div class="lista-transacoes" style="margin-top: 15px; gap: 8px;">
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px; display:flex; justify-content:space-between;">
                                    <span style="font-size:13px; color:#94a3b8;">Julho / 2026</span>
                                    <span class="text-vermelho" style="font-weight:bold;">R$ 250,00</span>
                                </div>
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px; display:flex; justify-content:space-between;">
                                    <span style="font-size:13px; color:#94a3b8;">Agosto / 2026</span>
                                    <span class="text-vermelho" style="font-weight:bold;">R$ 250,00</span>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Histórico de Faturas Passadas (Abaixo da Projeção) -->
                        <div class="card-grafico">
                            <h3>⏮️ Histórico de Faturas Pagas</h3>
                            <div class="lista-transacoes" style="margin-top: 15px; gap: 8px;">
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px; border-left: 3px solid #64748b; display:flex; justify-content:space-between;">
                                    <span style="font-size:13px; color:#64748b;">Maio / 2026</span>
                                    <span style="color:#94a3b8; font-weight:bold;">R$ 1.100,00</span>
                                </div>
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px; border-left: 3px solid #64748b; display:flex; justify-content:space-between;">
                                    <span style="font-size:13px; color:#64748b;">Abril / 2026</span>
                                    <span style="color:#94a3b8; font-weight:bold;">R$ 980,40</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

<section id="aba-dividas" class="conteudo-aba">
                
                <div class="cards-resumo">
                    <div class="card card-dividas">
                        <h3>Dívida Consolidada Total</h3>
                        <div class="valor text-vermelho">R$ 24.500,00</div>
                    </div>
                    <div class="card card-investido" style="border-left-color: #f59e0b;">
                        <h3>Compromisso Mensal Atual</h3>
                        <div class="valor" style="color: #f59e0b;">R$ 1.150,00 / mês</div>
                    </div>
                    <div class="card card-saldo">
                        <h3>Economia Potencial (Amortização)</h3>
                        <div class="valor text-verde">R$ 3.420,00</div>
                    </div>
                </div>

                <div class="grid-graficos">
                    <div class="card-grafico" style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="barra-ferramentas-tabela">
                            <h3 style="margin-bottom: 0; color: #f8fafc;">📉 Cronograma de Amortização de Contratos</h3>
                            <div class="filtros-rapidos">
                                <button class="btn-filtro active" onclick="alert('Filtrando todos os contratos')">Todos os Contratos</button>
                                <button class="btn-filtro" onclick="alert('Filtrando Financiamento Carro')">🚗 Financiamento Carro</button>
                            </div>
                        </div>

                        <div style="overflow-x: auto; flex: 1;">
                            <table class="tabela-financeira" id="tabela-dividas-detalhada">
                                <thead>
                                    <tr>
                                        <th width="40">Status</th>
                                        <th>Contrato / Descrição</th>
                                        <th style="text-align: right;">Valor Nominal</th>
                                        <th style="text-align: right; color: #10b981;">Amortização (Seca)</th>
                                        <th style="text-align: right; color: #f87171;">Juros / Taxas</th>
                                        <th style="text-align: right;">Saldo Devedor</th>
                                        <th width="100" style="text-align: center;">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="linha-registro">
                                        <td><span class="visto-conciliacao verificado" onclick="alternarConciliacao(this)">✅</span></td>
                                        <td>🚗 Financiamento Onix - Parc. 14/48 (SAC)</td>
                                        <td style="text-align: right; font-weight: bold;">R$ 850,00</td>
                                        <td class="text-verde" style="text-align: right;">R$ 520,00</td>
                                        <td class="text-vermelho" style="text-align: right;">R$ 330,00</td>
                                        <td style="text-align: right; font-weight: bold; color: #94a3b8;">R$ 23.650,00</td>
                                        <td style="text-align: center;">
                                            <div class="wrapper-acoes-tabela">
                                                <button class="btn-acao-tabela btn-antecipar" onclick="abrirSimuladorAmortizacao('Financiamento Onix', 23650.00)" title="🧮 Simular amortização antecipada">🧮</button>
                                                <button class="btn-acao-tabela btn-editar" title="📎 Anexar comprovante ou boleto">📎</button>
                                                <button class="btn-acao-tabela btn-excluir" title="🗑️ Excluir dívida">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="linha-registro">
                                        <td><span class="visto-conciliacao" onclick="alternarConciliacao(this)">⬜</span></td>
                                        <td>🏦 Empréstimo Inter - Parc. 03/12 (PRICE)</td>
                                        <td style="text-align: right; font-weight: bold;">R$ 300,00</td>
                                        <td class="text-verde" style="text-align: right;">R$ 180,00</td>
                                        <td class="text-vermelho" style="text-align: right;">R$ 120,00</td>
                                        <td style="text-align: right; font-weight: bold; color: #94a3b8;">R$ 2.700,00</td>
                                        <td style="text-align: center;">
                                            <div class="wrapper-acoes-tabela">
                                                <button class="btn-acao-tabela btn-antecipar" onclick="abrirSimuladorAmortizacao('Empréstimo Inter', 2700.00)" title="🧮 Simular amortização antecipada">🧮</button>
                                                <button class="btn-acao-tabela btn-editar" title="📎 Anexar comprovante ou boleto">📎</button>
                                                <button class="btn-acao-tabela btn-excluir" title="🗑️ Excluir dívida">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        
                        <button class="btn-acao-rapida btn-vermelho-bg" onclick="abrirGavetaDivida()" style="width: 100%;">📉 Registrar Nova Dívida</button>

                        <div class="card-grafico">
                            <h3>📊 Índice de Endividamento</h3>
                            <div style="margin-top: 12px;">
                                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #94a3b8; margin-bottom: 6px;">
                                    <span>Zona de Atenção: 35%</span>
                                    <span>Compromisso Patrimonial</span>
                                </div>
                                <div class="barra-progresso-container">
                                    <div class="barra-progresso-preenchimento" style="width: 35%; background-color: #f59e0b;"></div>
                                </div>
                                <p style="font-size: 11px; color: #64748b; margin-top: 8px;">Suas dívidas representam 35% do seu patrimônio total guardado.</p>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>💸 Custo Efetivo Total (CET)</h3>
                            <div class="lista-transacoes" style="margin-top: 12px; gap: 6px;">
                                <div class="item-transacao" style="background-color:#0f172a; padding:10px; display:flex; justify-content:space-between; font-size:12px;">
                                    <span style="color:#94a3b8;">Valor Original Seco:</span>
                                    <span style="color:#f8fafc; font-weight:bold;">R$ 20.000,00</span>
                                </div>
                                <div class="item-transacao" style="background-color:#0f172a; padding:10px; display:flex; justify-content:space-between; font-size:12px;">
                                    <span style="color:#94a3b8;">Montante Final com Juros:</span>
                                    <span style="color:#f8fafc; font-weight:bold;">R$ 28.500,00</span>
                                </div>
                                <div class="item-transacao" style="background-color:#0f172a; padding:10px; display:flex; justify-content:space-between; font-size:12px; border-left: 3px solid #ef4444;">
                                    <span style="color:#ef4444; font-weight:bold;">Custo Real do Juro:</span>
                                    <span class="text-vermelho" style="font-weight:bold;">R$ 8.500,00</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>🔥 Rank de Urgência (Estancar Juros)</h3>
                            <div class="lista-transacoes" style="margin-top: 10px; gap: 8px;">
                                <div class="item-transacao" style="background-color:#0f172a; padding:10px; display:flex; justify-content:space-between; border-left: 3px solid #ef4444;">
                                    <span style="font-size:13px; font-weight:bold; color:#f8fafc;">1. Empréstimo Inter</span>
                                    <span class="text-vermelho" style="font-weight:bold; font-size:12px;">22% a.a.</span>
                                </div>
                                <div class="item-transacao" style="background-color:#0f172a; padding:10px; display:flex; justify-content:space-between; border-left: 3px solid #f59e0b;">
                                    <span style="font-size:13px; font-weight:bold; color:#f8fafc;">2. Financiamento Onix</span>
                                    <span style="font-weight:bold; color:#f59e0b; font-size:12px;">11,5% a.a.</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-grafico" style="margin-top: 20px;">
                    <h3>🚀 Previsão de Liberação de Renda (Linha do Tempo)</h3>
                    <div class="linha-tempo-renda-container" style="display: flex; gap: 20px; margin-top: 15px; overflow-x: auto; padding-bottom: 5px;">
                        
                        <div class="bloco-linha-tempo">
                            <span class="data-badge">Outubro / 2026</span>
                            <h4>Fim do Empréstimo Inter</h4>
                            <p class="text-verde">+ R$ 300,00 / mês liberados</p>
                        </div>

                        <div class="bloco-linha-tempo">
                            <span class="data-badge" style="background-color: #4c1d95; color: #c084fc;">Março / 2028</span>
                            <h4>Fim do Financiamento Onix</h4>
                            <p class="text-verde">+ R$ 850,00 / mês liberados</p>
                        </div>

                    </div>
                </div>

            </section>
            <section id="aba-investimentos" class="conteudo-aba">
                <div class="cards-resumo">
                    <div class="card card-investido">
                        <h3>💰 Patrimônio Total Investido</h3>
                        <div class="valor text-azul">R$ 18.400,00</div>
                    </div>
                    <div class="card card-saldo">
                        <h3>📈 Rentabilidade do Mês</h3>
                        <div class="valor text-verde">+ R$ 240,50 <span style="font-size: 13px; font-weight: 500;">(+ 0,85%)</span></div>
                    </div>
                    <div class="card card-dividas" style="border-left-color: #a855f7;">
                        <h3>🎯 Progresso da Meta Principal</h3>
                        <div class="valor" style="color: #c084fc;">45% <span style="font-size: 12px; color: #94a3b8; font-weight: 500;">(Reserva de Emergência)</span></div>
                    </div>
                </div>

                <div class="grid-graficos">
                    <div class="card-grafico">
                        <h3>📈 Evolução Patrimonial Histórica</h3>
                        <div class="canvas-container">
                            <canvas id="graficoInvestEvolucao"></canvas>
                        </div>
                    </div>
                    <div class="card-grafico">
                        <h3>🍕 Alocação de Ativos (Classes)</h3>
                        <div class="canvas-container">
                            <canvas id="graficoInvestAlocacao"></canvas>
                        </div>
                    </div>
                </div>

                <div class="grid-home-inferior">
                    <div class="card-grafico">
                        <h3>📊 Seus Ativos e Aplicações</h3>
                        <div style="overflow-x: auto; margin-top: 15px;">
                            <table class="tabela-financeira">
                                <thead>
                                    <tr>
                                        <th>Ativo / Instituição</th>
                                        <th>Tipo / Classe</th>
                                        <th style="text-align: right;">Valor Aplicado</th>
                                        <th style="text-align: right;">Valor Atual</th>
                                        <th style="text-align: center;">Liquidez</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="linha-registro">
                                        <td>🏦 Tesouro Selic - Corretora Nu</td>
                                        <td><span class="badge badge-fixa">Pós-fixado</span></td>
                                        <td style="text-align: right;">R$ 5.000,00</td>
                                        <td class="text-verde" style="text-align: right; font-weight: bold;">R$ 5.210,00</td>
                                        <td style="text-align: center;"><span class="badge badge-variavel">Imediata (D+0)</span></td>
                                    </tr>
                                    <tr class="linha-registro">
                                        <td>🍊 CDB 110% - Banco Inter</td>
                                        <td><span class="badge badge-fixa">Pós-fixado</span></td>
                                        <td style="text-align: right;">R$ 3.000,00</td>
                                        <td class="text-verde" style="text-align: right; font-weight: bold;">R$ 3.120,50</td>
                                        <td style="text-align: center;"><span class="badge badge-fixa" style="background-color:#334155; color:#94a3b8;">Venc. 2028</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-acao-rapida btn-verde-bg" onclick="alert('Formulário de Novo Aporte em breve!')">📥 Novo Aporte</button>
                            <button class="btn-acao-rapida" style="background-color:#475569;" onclick="alert('Formulário de Registro de Resgate em breve!')">📤 Registrar Resgate</button>
                        </div>

                        <div class="card-grafico">
                            <h3>🔔 Alertas de Vencimento</h3>
                            <div class="lista-alertas">
                                <div class="card-alerta" style="border-left-color: #38bdf8;">
                                    <div class="alerta-info">
                                        <h4>LCI LCA Prefixado</h4>
                                        <span>Vence em 18 dias • Reinvestir</span>
                                    </div>
                                    <div class="alerta-valor">R$ 4.000</div>
                                </div>
                            </div>
                        </div>

                        <div class="card-grafico">
                            <h3>🎯 Proventos Recebidos (Mês)</h3>
                            <div class="lista-transacoes" style="margin-top: 12px; gap: 8px;">
                                <div class="item-transacao" style="background-color:#0f172a; padding:12px; display:flex; justify-content:space-between;">
                                    <span style="font-size:13px; color:#c084fc; font-weight:bold;">💸 Dividendos FIIs</span>
                                    <span class="text-verde" style="font-weight:bold;">+ R$ 42,50</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="aba-metas" class="conteudo-aba">
                <div class="painel-dark">
                    <h3>🎯 Metas e Objetivos</h3>
                    <p style="color: #94a3b8; margin-top: 10px;">Barra de evolução da reserva de emergência e conquistas programadas.</p>
                </div>
            </section>

            <section id="aba-config" class="conteudo-aba">
                <div class="painel-dark">
                    <h3>⚙️ Configurações e Limites</h3>
                    <p style="color: #94a3b8; margin-top: 10px;">Customização das categorias e travas de teto de gastos.</p>
                </div>
            </section>

            <section id="aba-backup" class="conteudo-aba">
                <div class="painel-dark">
                    <h3>💾 Importar / Exportar (Backup)</h3>
                    <p style="color: #94a3b8; margin-top: 10px;">Ferramenta de download em arquivo .xls ou restauração direta do banco de dados.</p>
                </div>
            </section>

        </main>
    </div>

    <div id="gaveta-cadastro" class="gaveta-container">
        <div class="gaveta-overlay" onclick="fecharGavetaLateral()"></div>
        <div class="gaveta-conteudo">
            <div class="gaveta-header">
                <h3 id="gaveta-titulo">📋 Cadastrar Movimentação</h3>
                <button class="btn-fechar-gaveta" onclick="fecharGavetaLateral()">✕</button>
            </div>
            
            <form action="salvar_movimentacao.php" method="POST" enctype="multipart/form-data" class="gaveta-form">
                <input type="hidden" id="form-tipo-registro" name="tipo">

                <div class="campo">
                    <label for="form-valor">Valor (R$)</label>
                    <input type="number" step="0.01" id="form-valor" name="valor" placeholder="0,00" required>
                </div>

                <div class="campo">
                    <label for="form-descricao">Descrição / Título</label>
                    <input type="text" id="form-descricao" name="descricao" placeholder="Ex: Mercado, Notebook, Uber..." required>
                </div>

                <div class="campo" id="bloco-categoria-despesa">
                    <label for="form-categoria-desp">Categoria de Despesa</label>
                    <select id="form-categoria-desp" name="categoria_despesa">
                        <option value="Alimentacao">🛒 Alimentação</option>
                        <option value="Transporte">🚗 Transporte</option>
                        <option value="Lazer">🍔 Lazer</option>
                        <option value="Moradia">🏠 Moradia</option>
                    </select>
                </div>

                <div class="campo" id="bloco-categoria-receita" style="display: none;">
                    <label for="form-categoria-rec">Categoria de Entrada</label>
                    <select id="form-categoria-rec" name="categoria_receita">
                        <option value="Salario">💼 Salário</option>
                        <option value="Rendimentos">📈 Rendimentos</option>
                        <option value="Extra">💰 Renda Extra</option>
                    </select>
                </div>

                <div id="bloco-campos-compra-parcelada" style="display: none; flex-direction: column; gap: 20px;">
                    <div class="campo-linha">
                        <div class="campo">
                            <label for="compra-qtd-parcelas">Número de Parcelas</label>
                            <input type="number" id="compra-qtd-parcelas" name="total_parcelas" placeholder="Ex: 12" min="1" oninput="calcularPreviaParcela()">
                        </div>
                        <div class="campo">
                            <label>Valor Mensal (Prévia)</label>
                            <input type="text" id="previa-valor-parcela" readonly placeholder="R$ 0,00" style="background-color: #0f172a; color: #10b981; font-weight: bold; border-style: dashed;">
                        </div>
                    </div>
                    <div class="campo">
                        <label for="compra-vinculo-cartao">Selecione o Cartão Utilizado</label>
                        <select id="compra-vinculo-cartao" name="cartao_id">
                            <option value="1">💜 Nubank MasterCard</option>
                            <option value="2">🧡 Banco Inter</option>
                        </select>
                    </div>
                </div>

                <div id="bloco-campos-novo-cartao" style="display: none; flex-direction: column; gap: 20px;">
                    <div class="campo">
                        <label for="cartao-limite">Limite Total Disponibilizado</label>
                        <input type="number" step="0.01" id="cartao-limite" name="limite_total" placeholder="0,00">
                    </div>
                    <div class="campo-linha">
                        <div class="campo">
                            <label for="cartao-fechamento">Dia Fechamento</label>
                            <input type="number" id="cartao-fechamento" name="dia_fechamento" placeholder="Ex: 28" min="1" max="31">
                        </div>
                        <div class="campo">
                            <label for="cartao-vencimento">Dia Vencimento</label>
                            <input type="number" id="cartao-vencimento" name="dia_vencimento" placeholder="Ex: 05" min="1" max="31">
                        </div>
                    </div>
                    <div class="campo">
                        <label for="cartao-cor">Personalização Visual (Cor do Card)</label>
                        <input type="color" id="cartao-cor" name="cor_cartao" value="#38bdf8" style="height: 45px; padding:0; cursor:pointer;">
                    </div>
                </div>

                <div class="campo-linha" id="linha-metodo-data-padrao">
                    <div class="campo">
                        <label for="form-metodo" id="label-metodo-conta">Método de Pagamento</label>
                        <select id="form-metodo" name="metodo_pagamento">
                            <option value="PIX">PIX</option>
                            <option value="Credito">Cartão de Crédito</option>
                            <option value="Debito">Cartão de Débito</option>
                            <option value="Dinheiro">Dinheiro Físico</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="form-data">Data</label>
                        <input type="date" id="form-data" name="data_competencia" value="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <div class="campo-linha" id="linha-subtipo-recorrencia-padrao">
                    <div class="campo">
                        <label for="form-subtipo">Tipo de Gasto</label>
                        <select id="form-subtipo" name="subtipo">
                            <option value="Variavel">Variável</option>
                            <option value="Fixa">Fixa</option>
                            <option value="Nenhum">Nenhum</option>
                        </select>
                    </div>
                    <div class="campo" style="display: flex; flex-direction: column; justify-content: center;">
                        <label>Controle de Recorrência</label>
                        <div class="container-switch-recorrencia">
                            <input type="checkbox" id="switch-recorrencia" onchange="alternarCamposRecorrencia()">
                            <span style="font-size:13px; color:#94a3b8;">Fixa / Recorrente</span>
                        </div>
                    </div>
                </div>

                <div id="bloco-sub-recorrencia" style="display: none; background: #0f172a; padding: 15px; border-radius: 6px; border: 1px solid #334155;">
                    <div class="campo" style="margin-bottom: 12px;">
                        <label for="form-frequencia">Frequência de Repetição</label>
                        <select id="form-frequencia" name="frequencia">
                            <option value="Mensal">Repetir Todo Mês (Assinaturas)</option>
                            <option value="Semanal">Repetir Semanalmente</option>
                            <option value="Diario">Repetir Diariamente</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="form-termino">Lançar por quantos meses?</label>
                        <input type="number" id="form-termino" name="meses_limite" placeholder="Ex: 12">
                    </div>
                </div>

                <div class="campo" id="bloco-tags-padrao">
                    <label for="form-tags">Etiquetas / Tags Customizadas</label>
                    <input type="text" id="form-tags" name="tags" placeholder="Ex: #viagem2026, #streaming">
                </div>

                <div class="campo" id="bloco-comprovante-padrao">
                    <label for="form-comprovante">Anexo de Comprovante (Foto ou PDF)</label>
                    <input type="file" id="form-comprovante" name="comprovante">
                </div>

                <div id="bloco-campos-nova-divida" style="display: none; flex-direction: column; gap: 15px;">
                    <div class="campo-linha" style="display: flex; gap: 15px;">
                        <div class="campo" style="flex: 2;">
                            <label for="divida-taxa">Taxa de Juros (%)</label>
                            <input type="number" step="0.01" id="divida-taxa" name="taxa_juros" placeholder="Ex: 1.5">
                        </div>
                        <div class="campo" style="flex: 3;">
                            <label for="divida-periodo-juros">Período</label>
                            <select id="divida-periodo-juros" name="periodo_juros">
                                <option value="mensal">ao mês (a.m.)</option>
                                <option value="anual">ao ano (a.a.)</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="divida-amortizacao">Sistema de Amortização</label>
                        <select id="divida-amortizacao" name="sistema_amortizacao">
                            <option value="PRICE">Tabela PRICE (Parcelas Fixas)</option>
                            <option value="SAC">Tabela SAC (Parcelas Decrescentes)</option>
                            <option value="SemJuros">Sem Juros (Empréstimo Informal)</option>
                        </select>
                    </div>
                    <div class="campo-linha" style="display: flex; gap: 15px;">
                        <div class="campo" style="flex: 1;">
                            <label for="divida-prazo">Prazo Total (Meses)</label>
                            <input type="number" id="divida-prazo" name="prazo_meses" placeholder="Ex: 48" min="1">
                        </div>
                        <div class="campo" style="flex: 1;">
                            <label for="divida-garantia">Garantia Vinculada</label>
                            <input type="text" id="divida-garantia" name="garantia_bem" placeholder="Ex: Carro Onix 2022 ou Nenhum">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-salvar-gaveta">Salvar Transação</button>


            </form>
        </div>
    </div>

    <button class="fab-botao" onclick="abrirModalRapido()" title="Lançamento Rápido">+</button>

    <script src="script.js"></script>

    <div id="modal-confirmacao" class="modal-alert-container">
        <div class="modal-alert-overlay" onclick="fecharModalConfirmacao(false)"></div>
        <div class="modal-alert-conteudo">
            <div class="modal-alert-header">
                <h3 id="modal-alert-titulo">⚠️ Atenção</h3>
                <button class="btn-fechar-modal-alert" onclick="fecharModalConfirmacao(false)">✕</button>
            </div>
            <div class="modal-alert-body">
                <p id="modal-alert-mensagem">Deseja realmente prosseguir com esta ação?</p>
            </div>
            <div class="modal-alert-footer">
                <button id="modal-alert-btn-cancelar" class="btn-alert-secundario" onclick="fecharModalConfirmacao(false)">Cancelar</button>
                <button id="modal-alert-btn-confirmar" class="btn-alert-primario">Confirmar</button>
            </div>
        </div>
    </div>
</body>
</html>