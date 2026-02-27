<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $quantidade = intval($_POST['quantidade']);
    $usuario = trim($_POST['usuario']);
    $observacoes = trim($_POST['observacoes']);
    
    try {
        // Verificar estoque disponível
        $stmt = $conexao->prepare("
            SELECT 
                i.id,
                COALESCE(entradas.total_entrada, 0) - COALESCE(saidas.total_saida, 0) AS quantidade_atual
            FROM itens i
            LEFT JOIN (
                SELECT item_id, SUM(quantidade) as total_entrada
                FROM movimentacoes
                WHERE tipo_movimentacao = 'entrada'
                GROUP BY item_id
            ) entradas ON i.id = entradas.item_id
            LEFT JOIN (
                SELECT item_id, SUM(quantidade) as total_saida
                FROM movimentacoes
                WHERE tipo_movimentacao = 'saida'
                GROUP BY item_id
            ) saidas ON i.id = saidas.item_id
            WHERE i.id = :item_id
        ");
        
        $stmt->execute(['item_id' => $item_id]);
        $estoque = $stmt->fetch();
        
        if (!$estoque) {
            $_SESSION['mensagem'] = "Item não encontrado!";
            $_SESSION['tipo_mensagem'] = "erro";
            header("Location: saida_material.php");
            exit;
        }
        
        if ($estoque['quantidade_atual'] < $quantidade) {
            $_SESSION['mensagem'] = "Estoque insuficiente! Estoque atual: " . $estoque['quantidade_atual'];
            $_SESSION['tipo_mensagem'] = "erro";
            header("Location: saida_material.php");
            exit;
        }
        
        // Registrar saída
        $stmt = $conexao->prepare("
            INSERT INTO movimentacoes (item_id, tipo_movimentacao, quantidade, usuario, observacoes) 
            VALUES (:item_id, 'saida', :quantidade, :usuario, :obs)
        ");
        
        $stmt->execute([
            'item_id' => $item_id,
            'quantidade' => $quantidade,
            'usuario' => $usuario,
            'obs' => $observacoes
        ]);
        
        $_SESSION['mensagem'] = "Saída registrada com sucesso!";
        $_SESSION['tipo_mensagem'] = "sucesso";
        header("Location: saida_material.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = "Erro ao registrar saída: " . $e->getMessage();
        $_SESSION['tipo_mensagem'] = "erro";
        header("Location: saida_material.php");
        exit;
    }
}

header("Location: index.php");
exit;
?>


