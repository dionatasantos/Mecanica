<?php
    header('Content-Type: application/json');
    require 'conexao.php';

    $placa = strtoupper(trim($_GET['placa'] ?? ''));

    if (empty($placa)) {
        echo json_encode(['erro' => 'Informe a placa do veículo.']);
        exit;
    }

    $sql = "SELECT 
                v.id AS veiculo_id, v.placa, v.modelo, v.ano, v.km_atual,
                c.nome AS cliente_nome, c.telefone,
                o.id AS orcamento_id, o.data_emissao, o.status, o.valor_total, o.observacoes
            FROM veiculos v
            INNER JOIN clientes c ON v.cliente_id = c.id
            LEFT JOIN orcamentos o ON o.veiculo_id = v.id
            WHERE v.placa = ?
            ORDER BY o.data_emissao DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$placa]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($resultados);
?>