<?php
require_once 'conexao.php';

try {
    // 1. Total de Receitas Líquidas Recebidas (Pagas)
    $stmt = $pdo->query("SELECT SUM(valor) as total FROM lancamentos WHERE tipo = 'Receita' AND status_pagamento = 1");
    $receitas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // 2. Total de Despesas Pagas
    $stmt = $pdo->query("SELECT SUM(valor) as total FROM lancamentos WHERE tipo = 'Despesa' AND status_pagamento = 1");
    $despesas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    $saldo_livre = $receitas - $despesas;

    // 3. Total em Investimentos
    $stmt = $pdo->query("SELECT SUM(valor) as total FROM lancamentos WHERE tipo = 'Investimento'");
    $total_investido = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // 4. Total em Dívidas Pendentes (Não Pagas)
    $stmt = $pdo->query("SELECT SUM(valor) as total FROM lancamentos WHERE tipo = 'Divida' AND status_pagamento = 0");
    $total_dividas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

} catch (PDOException $e) {
    die("Erro ao calcular saldos: " . $e->getMessage());
}
?>