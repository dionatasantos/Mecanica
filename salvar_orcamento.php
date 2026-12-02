<?php
header('Content-Type: application/json');
require 'conexao.php';

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados || empty($dados['veiculo_id']) || empty($dados['itens'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Veículo e itens do orçamento são obrigatórios.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Atualiza o KM atual do veículo se informado
    if (!empty($dados['km_atual'])) {
        $stmtKm = $pdo->prepare("UPDATE veiculos SET km_atual = ? WHERE id = ?");
        $stmtKm->execute([$dados['km_atual'], $dados['veiculo_id']]);
    }

    // 2. Insere o cabeçalho do orçamento
    $stmtOrc = $pdo->prepare("INSERT INTO orcamentos (veiculo_id, status, valor_total, observacoes) VALUES (?, ?, ?, ?)");
    $stmtOrc->execute([
        $dados['veiculo_id'],
        $dados['status'] ?? 'Pendente',
        $dados['valor_total'],
        $dados['observacoes'] ?? ''
    ]);
    $orcamentoId = $pdo->lastInsertId();

    // 3. Insere cada peça ou serviço
    $stmtItem = $pdo->prepare("INSERT INTO itens_orcamento (orcamento_id, tipo, descricao, quantidade, valor_unitario) VALUES (?, ?, ?, ?, ?)");
    foreach ($dados['itens'] as $item) {
        $stmtItem->execute([
            $orcamentoId,
            $item['tipo'],
            $item['descricao'],
            $item['quantidade'],
            $item['valor_unitario']
        ]);
    }

    $pdo->commit();
    echo json_encode(['sucesso' => true, 'orcamento_id' => $orcamentoId]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao salvar orçamento: ' . $e->getMessage()]);
}
?>