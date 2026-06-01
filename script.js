// ==========================================================================
// VARIÁVEIS GLOBAIS DE CONTROLE DO MOTOR DE GRÁFICOS (CHART.JS)
// ==========================================================================
let chartPrincipal = null;
let chartCategorias = null;
let chartEvolucao = null;
let chartInvestEvolucao = null;
let chartInvestAlocacao = null;

let acaoConfirmadaCallback = null; // Callback para o Modal de Alerta Premium

// Configuração de Estilo Global do Chart.js para o Tema Escuro
Chart.defaults.color = '#94a3b8';      // Cores das fontes (Slate 400)
Chart.defaults.borderColor = '#334155';  // Linhas de grade (Slate 700)

// Inicialização Unificada do Sistema
window.addEventListener("DOMContentLoaded", function() {
    // Inicializa os gráficos da Home (Aba Dashboard)
    renderizarGraficoBarras();
    renderizarGraficoCategorias();
    renderizarGraficoEvolucao();
    
    // Inicializa os gráficos da Aba Investimentos
    renderizarGraficoInvestEvolucao();
    renderizarGraficoInvestAlocacao();

    // Event listener fixo para o botão de confirmação do Modal Alerta Premium
    const btnConfirmarAlert = document.getElementById("modal-alert-btn-confirmar");
    if (btnConfirmarAlert) {
        btnConfirmarAlert.addEventListener("click", function() {
            fecharModalConfirmacao(true);
        });
    }
});

// ==========================================================================
// GERENCIADOR GLOBAL DE NAVEGAÇÃO ENTRE ABAS
// ==========================================================================
function mudarAba(evento, idAba) {
    var conteudos = document.getElementsByClassName("conteudo-aba");
    for (var i = 0; i < conteudos.length; i++) {
        conteudos[i].style.display = "none";
    }

    var botoes = document.getElementsByClassName("btn-menu");
    for (var i = 0; i < botoes.length; i++) {
        botoes[i].classList.remove("active");
    }

    var abaAlvo = document.getElementById(idAba);
    if(abaAlvo) {
        abaAlvo.style.display = "block";
    }
    
    evento.currentTarget.classList.add("active");

    var textoBotao = evento.currentTarget.textContent;
    document.getElementById("nome-pagina-atual").textContent = textoBotao;
}

// ==========================================================================
// INDÚSTRIA DE GRÁFICOS DA HOME (ABA DASHBOARD)
// ==========================================================================
function renderizarGraficoBarras() {
    const canvas = document.getElementById('graficoPrincipal');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    
    if (chartPrincipal) chartPrincipal.destroy();
    document.getElementById("titulo-grafico-principal").textContent = "📊 Entradas vs. Saídas";

    chartPrincipal = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [
                {
                    label: 'Receitas',
                    data: [4500, 4800, 5100, 4900, 5200, 5500],
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderRadius: 4
                },
                {
                    label: 'Despesas',
                    data: [3200, 3900, 2800, 4100, 3500, 3100],
                    backgroundColor: 'rgba(248, 113, 113, 0.8)',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

function renderizarGraficoLinha() {
    const canvas = document.getElementById('graficoPrincipal');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    
    if (chartPrincipal) chartPrincipal.destroy();
    document.getElementById("titulo-grafico-principal").textContent = "📈 Evolução do Patrimônio";

    chartPrincipal = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Total Acumulado',
                data: [10000, 11200, 13500, 14300, 16000, 18400],
                borderColor: '#38bdf8',
                backgroundColor: 'rgba(56, 189, 248, 0.1)',
                fill: true,
                tension: 0.3,
                borderWidth: 3,
                pointBackgroundColor: '#38bdf8'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } }
        }
    });
}

function renderizarGraficoCategorias() {
    const canvas = document.getElementById('graficoCategorias');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartCategorias) chartCategorias.destroy();

    chartCategorias = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Moradia', 'Alimentação', 'Transporte', 'Lazer'],
            datasets: [{
                data: [1200, 850, 400, 650],
                backgroundColor: ['#38bdf8', '#f59e0b', '#a855f7', '#ec4899'],
                borderWidth: 2,
                borderColor: '#1e293b'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { padding: 15 } } }
        }
    });
}

function renderizarGraficoEvolucao() {
    const canvas = document.getElementById('graficoEvolucaoMensal');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartEvolucao) chartEvolucao.destroy();

    chartEvolucao = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [
                {
                    label: 'Investido',
                    data: [1200, 2400, 3100, 4500, 5200, 6000],
                    borderColor: '#38bdf8',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3
                },
                {
                    label: 'Sobrou',
                    data: [800, 500, 1200, 400, 900, 1500],
                    borderColor: '#10b981',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 10 } } },
            scales: { y: { beginAtZero: true, ticks: { maxTicksLimit: 5 } } }
        }
    });
}

function alternarGraficoPrincipal(tipo) {
    if (tipo === 'barras') { renderizarGraficoBarras(); } 
    else if (tipo === 'linhas') { renderizarGraficoLinha(); }
}

// ==========================================================================
// GRÁFICOS AVANÇADOS DA ABA DE INVESTIMENTOS
// ==========================================================================
function renderizarGraficoInvestEvolucao() {
    const canvas = document.getElementById('graficoInvestEvolucao');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartInvestEvolucao) chartInvestEvolucao.destroy();

    chartInvestEvolucao = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Patrimônio Líquido',
                data: [12000, 13500, 14800, 16100, 17200, 18400],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.05)',
                fill: true,
                tension: 0.2,
                borderWidth: 3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
}

function renderizarGraficoInvestAlocacao() {
    const canvas = document.getElementById('graficoInvestAlocacao');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartInvestAlocacao) chartInvestAlocacao.destroy();

    chartInvestAlocacao = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Renda Fixa', 'Ações', 'FIIs', 'Cripto'],
            datasets: [{
                data: [65, 15, 12, 8],
                backgroundColor: ['#38bdf8', '#a855f7', '#f59e0b', '#ef4444'],
                borderWidth: 2,
                borderColor: '#1e293b'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
}

// ==========================================================================
// INTERATIVIDADE DA GAVETA LATERAL (SLIDE-OVER CONTROL)
// ==========================================================================
function abrirGavetaLateral(tipo) {
    document.getElementById("gaveta-cadastro").classList.add("active");
    document.getElementById("form-tipo-registro").value = tipo;
    
    const titulo = document.getElementById("gaveta-titulo");
    const blocoDesp = document.getElementById("bloco-categoria-despesa");
    const blocoRec = document.getElementById("bloco-categoria-receita");
    const labelMetodo = document.getElementById("label-metodo-conta");

    // Limpa e resguarda visibilidade de blocos estendidos de cartão
    document.getElementById("bloco-campos-novo-cartao").style.display = "none";
    document.getElementById("bloco-campos-compra-parcelada").style.display = "none";
    document.getElementById("linha-metodo-data-padrao").style.display = "flex";
    document.getElementById("linha-subtipo-recorrencia-padrao").style.display = "flex";
    document.getElementById("form-descricao").placeholder = "Ex: Mercado, Uber, Aluguel...";

    if (tipo === "Receita") {
        titulo.innerHTML = "🟢 Nova Receita (Entrada)";
        blocoDesp.style.display = "none";
        blocoRec.style.display = "block";
        labelMetodo.textContent = "Conta de Destino";
    } else {
        titulo.innerHTML = "🔴 Nova Despesa (Saída)";
        blocoDesp.style.display = "block";
        blocoRec.style.display = "none";
        labelMetodo.textContent = "Método de Pagamento";
    }
}

function fecharGavetaLateral() {
    document.getElementById("gaveta-cadastro").classList.remove("active");
}

function abrirModalRapido() {
    abrirGavetaLateral('Despesa');
}

function alternarCamposRecorrencia() {
    const isChecked = document.getElementById("switch-recorrencia").checked;
    document.getElementById("bloco-sub-recorrencia").style.display = isChecked ? "block" : "none";
}

// ==========================================================================
// COMPONENTES DE FILTROS E OPERAÇÕES EM LOTE DE TABELAS
// ==========================================================================
function filtrarTabelaDescricao() {
    const termo = document.getElementById("pesquisa-transacao").value.toLowerCase();
    const linhas = document.querySelectorAll("#tabela-movimentacoes tbody .linha-registro");

    linhas.forEach(linha => {
        const descricao = inlineData = linha.getElementsByTagName("td")[2].textContent.toLowerCase();
        linha.style.display = descricao.includes(termo) ? "" : "none";
    });
}

function filtrarTipo(tipo) {
    const botoes = document.querySelectorAll(".filtros-rapidos .btn-filtro");
    botoes.forEach(b => b.classList.remove("active"));
    event.currentTarget.classList.add("active");

    const lines = document.querySelectorAll("#tabela-movimentacoes tbody .linha-registro");
    lines.forEach(linha => {
        const tipoLinha = linha.getAttribute("data-tipo");
        linha.style.display = (tipo === "Todos" || tipoLinha === tipo) ? "" : "none";
    });
}

function alternarConciliacao(elemento) {
    if (elemento.classList.contains("verificado")) {
        elemento.classList.remove("verificado");
        elemento.textContent = "⬜";
    } else {
        elemento.classList.add("verificado");
        elemento.textContent = "✅";
    }
}

function marcarTodosCheckboxes(master) {
    const checkboxes = document.querySelectorAll(".check-item-tabela");
    checkboxes.forEach(cb => cb.checked = master.checked);
    atualizarContadorMassa();
}

function atualizarContadorMassa() {
    const selecionados = document.querySelectorAll(".check-item-tabela:checked").length;
    const blocoMassa = document.getElementById("bloco-acoes-massa");
    
    if (blocoMassa) {
        if (selecionados > 0) {
            blocoMassa.style.display = "flex";
            document.getElementById("qtd-selecionados").textContent = `${selecionados} item(ns) selecionado(s)`;
        } else {
            blocoMassa.style.display = "none";
        }
    }
}

// ==========================================================================
// SISTEMA PREMIUM DE EVENTOS DE CARTÕES E PARCELAMENTOS
// ==========================================================================
function abrirGavetaCartao(modo) {
    document.getElementById("gaveta-cadastro").classList.add("active");
    
    const titulo = document.getElementById("gaveta-titulo");
    const blocoCartao = document.getElementById("bloco-campos-novo-cartao");
    const blocoCompra = document.getElementById("bloco-campos-compra-parcelada");
    
    document.getElementById("bloco-categoria-despesa").style.display = "none";
    document.getElementById("bloco-categoria-receita").style.display = "none";
    document.getElementById("form-tipo-registro").value = "Despesa";

    if (modo === "Cartao") {
        titulo.innerHTML = "💳 Adicionar Novo Cartão de Crédito";
        blocoCartao.style.display = "flex";
        blocoCompra.style.display = "none";
        document.getElementById("linha-metodo-data-padrao").style.display = "none";
        document.getElementById("linha-subtipo-recorrencia-padrao").style.display = "none";
        document.getElementById("form-descricao").placeholder = "Ex: Nubank Visa, Itaú Personnalité";
    } else {
        titulo.innerHTML = "🛍️ Lançar Compra Parcelada Coletiva";
        blocoCartao.style.display = "none";
        blocoCompra.style.display = "flex";
        document.getElementById("bloco-categoria-despesa").style.display = "block";
        document.getElementById("linha-metodo-data-padrao").style.display = "flex";
        document.getElementById("linha-subtipo-recorrencia-padrao").style.display = "flex";
        document.getElementById("form-descricao").placeholder = "Ex: Notebook Gamer, Pneu de Carro";
    }
}

function calcularPreviaParcela() {
    const valorTotal = parseFloat(document.getElementById("form-valor").value) || 0;
    const qtdParcelas = parseInt(document.getElementById("compra-qtd-parcelas").value) || 1;
    
    if (valorTotal > 0 && qtdParcelas > 0) {
        const valorParcela = valorTotal / qtdParcelas;
        document.getElementById("previa-valor-parcela").value = "R$ " + valorParcela.toFixed(2).replace('.', ',');
    } else {
        document.getElementById("previa-valor-parcela").value = "R$ 0,00";
    }
}

function filtrarCartao(cartao) {
    const botoes = document.querySelectorAll("#aba-cartoes .btn-filtro");
    botoes.forEach(b => b.classList.remove("active"));
    event.currentTarget.classList.add("active");

    const linhas = document.querySelectorAll("#tabela-parcelas tbody .linha-registro");
    linhas.forEach(linha => {
        const cartaoLinha = inlineTarget = linha.getAttribute("data-cartao");
        linha.style.display = (cartao === "Todos" || cartaoLinha === cartao) ? "" : "none";
    });
}

// ==========================================================================
// ENGINE DE ALERTAS E CONFIRMAÇÕES CUSTOMIZADAS (MODAL PREMIUM)
// ==========================================================================
function exibirModalConfirmacao(titulo, mensagem, callbackConfirmar) {
    document.getElementById("modal-alert-titulo").innerHTML = titulo;
    document.getElementById("modal-alert-mensagem").innerHTML = mensagem;
    
    const btnConfirmar = document.getElementById("modal-alert-btn-confirmar");
    if (titulo.includes("EXCLUIR")) {
        btnConfirmar.style.backgroundColor = "#ef4444"; // Alerta vermelho destrutivo
    } else {
        btnConfirmar.style.backgroundColor = "#38bdf8"; // Azul do sistema para liquidação
    }

    acaoConfirmadaCallback = callbackConfirmar;
    document.getElementById("modal-confirmacao").classList.add("active");
}

function fecharModalConfirmacao(confirmou) {
    document.getElementById("modal-alert-container || modal-confirmacao").classList.remove("active");
    if (confirmou && acaoConfirmadaCallback) {
        acaoConfirmadaCallback();
    }
    acaoConfirmadaCallback = null;
}

// Funções de Linha remapeadas para disparar o Modal Inteligente
function pagarFaturaAutomatica(banco, valor) {
    exibirModalConfirmacao(
        "💳 QUITAR FATURA MENSAL",
        `Confirmar o pagamento da fatura do cartão <strong>${banco}</strong> no valor de <strong>R$ ${valor.toFixed(2).replace('.', ',')}</strong>?<br><br>Esta operação deduzirá o montante do seu saldo livre corrente automaticamente.`,
        function() {
            alert(`Fatura ${banco} liquidada! O saldo utilizado foi redefinido.`);
            location.reload();
        }
    );
}

function anteciparParcelasLote(item) {
    exibirModalConfirmacao(
        "⚡ ANTECIPAR PARCELAS",
        `Deseja antecipar todas as parcelas futuras de: <strong>"${item}"</strong>?<br><br>O sistema aplicará a amortização de juros padrão do banco para liquidação em lote de forma imediata.`,
        function() {
            alert(`Sucesso! Parcelas do investimento "${item}" antecipadas e consolidadas.`);
            location.reload();
        }
    );
}

function editarParcelamento(nomeItem) {
    abrirGavetaCartao('Compra');
    document.getElementById("gaveta-titulo").innerHTML = `✏️ Editar: ${nomeItem}`;
    document.getElementById("form-descricao").value = nomeItem;
}

function excluirParcelamento(nomeItem) {
    exibirModalConfirmacao(
        "⚠️ EXCLUIR PARCELAMENTO",
        `Deseja realmente excluir o parcelamento de <strong>"${nomeItem}"</strong>?<br><br>Esta ação apagará a compra mãe e todas as parcelas futuras geradas automaticamente no banco de dados.`,
        function() {
            alert(`O parcelamento de "${nomeItem}" foi removido com sucesso.`);
            location.reload();
        }
    );
}

function executarAcaoMassa(acao) {
    if (acao === 'excluir') {
        exibirModalConfirmacao(
            "⚠️ EXCLUIR REGISTROS EM MASSA",
            "Deseja realmente excluir todos os registros selecionados em lote?<br><br>Esta operação é definitiva e não poderá ser desfeita.",
            function() {
                alert("Ação em lote executada com sucesso!");
                location.reload();
            }
        );
    }
}

// ==========================================================================
// OPERAÇÕES OPERACIONAIS PARA A ABA DE DÍVIDAS E EMPRÉSTIMOS
// ==========================================================================

function abrirGavetaDivida() {
    document.getElementById("gaveta-cadastro").classList.add("active");
    
    const titulo = document.getElementById("gaveta-titulo");
    const blocoDivida = document.getElementById("bloco-campos-nova-divida");
    
    // Esconde os seletores padrão de outras abas para evitar quebra estética
    document.getElementById("bloco-categoria-despesa").style.display = "none";
    document.getElementById("bloco-categoria-receita").style.display = "none";
    document.getElementById("bloco-campos-novo-cartao").style.display = "none";
    document.getElementById("bloco-campos-compra-parcelada").style.display = "none";
    
    // Mostra a estrutura padrão de data e valor reajustada
    document.getElementById("linha-metodo-data-padrao").style.display = "flex";
    document.getElementById("linha-subtipo-recorrencia-padrao").style.display = "none"; // Oculta recorrência simples
    
    titulo.innerHTML = "📉 Registrar Nova Dívida / Financiamento";
    blocoDivida.style.display = "flex";
    
    document.getElementById("form-tipo-registro").value = "Despesa";
    document.getElementById("form-descricao").placeholder = "Ex: Financiamento Caixa, Empréstimo Pessoal";
    document.getElementById("label-metodo-conta").textContent = "Instituição de Origem";
}

// Requisito 3: Calculadora de Amortização Inteligente integrada ao Modal Customizado
function abrirSimuladorAmortizacao(contrato, saldoDevedor) {
    const valorExtraSimulado = 1000.00; // Valor base padrão simulado
    
    // Cálculo de negócio simulado: Abatendo R$ 1000 direto no saldo seco elimina juros futuros em cascata
    const parcelasEliminadas = contrato.includes("Inter") ? 4 : 2;
    const jurosEconomizados = contrato.includes("Inter") ? 480.00 : 310.00;

    exibirModalConfirmacao(
        "🧮 CALCULADORA DE AMORTIZAÇÃO EXTRA",
        `Simulação de aporte extra para o contrato: <strong>${contrato}</strong><br><br>` +
        `Injetando um valor extra de <strong>R$ ${valorExtraSimulado.toFixed(2).replace('.', ',')}</strong> neste mês:<br>` +
        `• Você elimina <strong>${parcelasEliminadas} parcelas</strong> direto do final do contrato.<br>` +
        `• Reduz o Saldo Devedor para: <strong>R$ ${(saldoDevedor - valorExtraSimulado).toFixed(2).replace('.', ',')}</strong>.<br>` +
        `• Total de economia em juros puros: <span class="text-verde" style="font-weight:bold;">R$ ${jurosEconomizados.toFixed(2).replace('.', ',')}</span>.<br><br>` +
        `Deseja efetivar o pagamento deste aporte extra agora para abater no saldo real?`,
        function() {
            alert(`Aporte extra de Amortização registrado com sucesso! R$ ${valorExtraSimulado.toFixed(2).replace('.', ',')} abatidos do saldo seco.`);
            location.reload();
        }
    );
}

// Funções adicionais vazias prontas para receber regras de filtragem locais
function alternarVisaoCalendario() { alert("Funcionalidade de Calendário Mensal será integrada na próxima etapa!"); }
function filtrarPorCategoria(cat) { alert(`Filtrando tabela local pela categoria: ${cat}`); }
function ordenarTabela(coluna) { alert(`Ordenando registros ativos pela coluna: ${coluna.toUpperCase()}`); }