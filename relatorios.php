<?php
session_start();
include 'conexao.php';

$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : '';
$data_fim    = isset($_GET['data_fim']) ? $_GET['data_fim'] : '';

$resultado   = [];
$total_geral = 0;

if (!empty($data_inicio) && !empty($data_fim)) {
    $sql = "
        SELECT 
            i.codigo_interno,
            i.nome,
            i.marca,
            i.tipo,
            i.valor_unitario,
            SUM(m.quantidade) AS quantidade_total,
            SUM(m.quantidade * i.valor_unitario) AS valor_total
        FROM movimentacoes m
        JOIN itens i ON i.id = m.item_id
        WHERE m.tipo_movimentacao = 'saida'
          AND m.data_movimentacao::date BETWEEN :inicio AND :fim
        GROUP BY 
            i.codigo_interno,
            i.nome,
            i.marca,
            i.tipo,
            i.valor_unitario
        ORDER BY i.nome
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->execute([
        ':inicio' => $data_inicio,
        ':fim'    => $data_fim
    ]);

    $resultado = $stmt->fetchAll();

    foreach ($resultado as $linha) {
        $total_geral += (float) $linha['valor_total'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios de Consumo</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Relatórios</h1>
        <p>Valor total de materiais utilizados (saídas) por período</p>

        <form method="GET" class="form-consulta">
            <div class="form-group">
                <label for="data_inicio">Data inicial</label>
                <input type="date" id="data_inicio" name="data_inicio" 
                       value="<?php echo htmlspecialchars($data_inicio); ?>" required>
            </div>

            <div class="form-group">
                <label for="data_fim">Data final</label>
                <input type="date" id="data_fim" name="data_fim" 
                       value="<?php echo htmlspecialchars($data_fim); ?>" required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn-primary">Gerar Relatório</button>
                <a href="index.php" class="btn-secondary">Voltar</a>
            </div>
        </form>

        <?php if (!empty($data_inicio) && !empty($data_fim)) : ?>
            <h2>Resultado do período</h2>

            <?php if (empty($resultado)) : ?>
                <p class="sem-dados">Nenhuma saída registrada nesse período.</p>
            <?php else : ?>
                <div class="estoque-container">
                    <table class="tabela-estoque">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nome</th>
                                <th>Qtde. total</th>
                                <th>Valor unitário (R$)</th>
                                <th>Valor total (R$)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultado as $linha) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($linha['codigo_interno']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                    <td><?php echo (int) $linha['quantidade_total']; ?></td>
                                    <td>
                                        <?php 
                                            echo number_format(
                                                (float) $linha['valor_unitario'], 
                                                2, ',', '.'
                                            ); 
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                            echo number_format(
                                                (float) $linha['valor_total'], 
                                                2, ',', '.'
                                            ); 
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="4" style="text-align:right; font-weight:bold;">
                                    Total geral do período (R$):
                                </td>
                                <td style="font-weight:bold;">
                                    <?php echo number_format($total_geral, 2, ',', '.'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
