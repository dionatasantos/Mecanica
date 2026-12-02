<?php
header('Content-Type: application/json');
require 'conexao.php';

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados || empty($dados['nome']) || empty($dados['placa']) || empty($dados['modelo'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Nome, placa e modelo são obrigatórios.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Insere o cliente
    $stmtCliente = $pdo->prepare("INSERT INTO clientes (nome, telefone, cpf_cnpj) VALUES (?, ?, ?)");
    $stmtCliente->execute([
        $dados['nome'],
        $dados['telefone'] ?? null,
        $dados['cpf_cnpj'] ?? null
    ]);
    $clienteId = $pdo->lastInsertId();

    // 2. Insere o veículo vinculado ao cliente
    $stmtVeiculo = $pdo->prepare("INSERT INTO veiculos (cliente_id, placa, modelo, ano, km_atual) VALUES (?, ?, ?, ?, ?)");
    $stmtVeiculo->execute([
        $clienteId,
        strtoupper($dados['placa']),
        $dados['modelo'],
        $dados['ano'] ?? null,
        $dados['km_atual'] ?? null
    ]);
    $veiculoId = $pdo->lastInsertId();

    $pdo->commit();
    echo json_encode([
        'sucesso' => true,
        'cliente_id' => $clienteId,
        'veiculo_id' => $veiculoId
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao salvar: ' . $e->getMessage()]);
}
?>