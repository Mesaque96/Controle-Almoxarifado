<?php
session_start();
include 'conexao.php';

// Se foi selecionado um item
$item_id = null;
$historial = [];
$item_info = null;
$estoque_atual = 0;

if (isset($_POST['item_id']) && !empty($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
    
    // Buscar informações do item
    $stmt = $conexao->prepare("SELECT * FROM itens WHERE id = :id");
    $stmt->execute(['id' => $item_id]);
    $item_info = $stmt->fetch();
    
    if ($item_info) {
        // Buscar histórico de movimentações
        $stmt = $conexao->prepare("
            SELECT 
                m.*,
                m.data_movimentacao
            FROM movimentacoes m
            WHERE m.item_id = :id
            ORDER BY m.data_movimentacao DESC
        ");
        $stmt->execute(['id' => $item_id]);
        $historial = $stmt->fetchAll();
        
        // Calcular estoque atual
        $stmt = $conexao->prepare("
            SELECT 
                COALESCE(SUM(CASE WHEN tipo_movimentacao = 'entrada' THEN quantidade ELSE -quantidade END), 0) as estoque
            FROM movimentacoes
            WHERE item_id = :id
        ");
        $stmt->execute(['id' => $item_id]);
        $result = $stmt->fetch();
        $estoque_atual = $result['estoque'];
    }
}

// Buscar todos os itens para o select
$stmt = $conexao->query("SELECT id, codigo_interno, nome, marca, tipo FROM itens ORDER BY nome");
$itens = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Item</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Consultar Item</h1>
        
        <form method="POST" class="form-consulta">
            <div class="form-group">
                <label for="item_id">Selecione o Item *</label>
                <select id="item_id" name="item_id" required>
                    <option value="">Selecione um item para consultar</option>
                    <?php foreach ($itens as $item): ?>
                        <option value="<?php echo $item['id']; ?>" <?php echo ($item_id == $item['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($item['codigo_interno'] . ' - ' . $item['nome'] . ' (' . $item['marca'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-primary">Consultar</button>
        </form>
        
        <?php if ($item_info): ?>
            <div class="info-item">
                <h2>Informações do Item</h2>
                <div class="info-grid">
                    <div><strong>Código Interno:</strong> <?php echo htmlspecialchars($item_info['codigo_interno']); ?></div>
                    <div><strong>Nome:</strong> <?php echo htmlspecialchars($item_info['nome']); ?></div>
                    <div><strong>Marca:</strong> <?php echo htmlspecialchars($item_info['marca']); ?></div>
                    <div><strong>Tipo:</strong> <?php echo htmlspecialchars($item_info['tipo']); ?></div>
                    <div><strong>Unidade:</strong> <?php echo htmlspecialchars($item_info['unidade_medida']); ?></div>
                    <div><strong>Estoque Atual:</strong> <span class="estoque-atual"><?php echo $estoque_atual; ?></span></div>
                </div>
                <?php if (!empty($item_info['observacoes'])): ?>
                    <div class="observacoes-item">
                        <strong>Observações:</strong>
                        <p><?php echo htmlspecialchars($item_info['observacoes']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="historico">
                <h2>Histórico de Movimentações</h2>
                <?php if (empty($historial)): ?>
                    <p class="sem-dados">Nenhuma movimentação registrada para este item.</p>
                <?php else: ?>
                    <table class="tabela-historico">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th>Quantidade</th>
                                <th>Usuário</th>
                                <th>Observações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historial as $mov): ?>
                                <tr class="<?php echo $mov['tipo_movimentacao'] == 'entrada' ? 'entrada' : 'saida'; ?>">
                                    <td><?php echo date('d/m/Y H:i', strtotime($mov['data_movimentacao'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $mov['tipo_movimentacao'] == 'entrada' ? 'badge-entrada' : 'badge-saida'; ?>">
                                            <?php echo $mov['tipo_movimentacao'] == 'entrada' ? 'Entrada' : 'Saída'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $mov['quantidade']; ?></td>
                                    <td><?php echo htmlspecialchars($mov['usuario'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($mov['observacoes'] ?: '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-buttons">
            <a href="index.php" class="btn-secondary">Voltar</a>
        </div>
    </div>
</body>
</html>


