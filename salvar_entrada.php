<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $quantidade = intval($_POST['quantidade']);
    $usuario = trim($_POST['usuario']);
    $observacoes = trim($_POST['observacoes']);
    
    try {
        $stmt = $conexao->prepare("
            INSERT INTO movimentacoes (item_id, tipo_movimentacao, quantidade, usuario, observacoes) 
            VALUES (:item_id, 'entrada', :quantidade, :usuario, :obs)
        ");
        
        $stmt->execute([
            'item_id' => $item_id,
            'quantidade' => $quantidade,
            'usuario' => $usuario,
            'obs' => $observacoes
        ]);
        
        $_SESSION['mensagem'] = "Entrada registrada com sucesso!";
        $_SESSION['tipo_mensagem'] = "sucesso";
        header("Location: entrada_material.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = "Erro ao registrar entrada: " . $e->getMessage();
        $_SESSION['tipo_mensagem'] = "erro";
        header("Location: entrada_material.php");
        exit;
    }
}

header("Location: index.php");
exit;
?>


