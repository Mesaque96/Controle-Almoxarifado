<?php
session_start();
include 'conexao.php';

// Buscar todos os itens cadastrados
$stmt = $conexao->query("SELECT id, codigo_interno, nome, marca, tipo FROM itens ORDER BY nome");
$itens = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saída de Material</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Saída de Material</h1>
        
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="mensagem <?php echo $_SESSION['tipo_mensagem']; ?>">
                <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem'], $_SESSION['tipo_mensagem']); ?>
            </div>
        <?php endif; ?>
        
        <form action="salvar_saida.php" method="POST" class="form-cadastro">
            <div class="form-group">
                <label for="item_id">Selecione o Item *</label>
                <select id="item_id" name="item_id" required>
                    <option value="">Selecione um item</option>
                    <?php foreach ($itens as $item): ?>
                        <option value="<?php echo $item['id']; ?>">
                            <?php echo htmlspecialchars($item['codigo_interno'] . ' - ' . $item['nome'] . ' (' . $item['marca'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantidade">Quantidade *</label>
                <input type="number" id="quantidade" name="quantidade" required min="1" 
                       placeholder="Quantidade a retirar">
            </div>
            
            <div class="form-group">
                <label for="usuario">Responsável pela Saída</label>
                <input type="text" id="usuario" name="usuario" 
                       placeholder="Nome do responsável pela saída">
            </div>
            
            <div class="form-group">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes" rows="4" 
                          placeholder="Finalidade da saída, departamento, etc."></textarea>
            </div>
            
            <div class="form-buttons">
                <button type="submit" class="btn-primary">Registrar Saída</button>
                <a href="index.php" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>


