<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_interno = trim($_POST['codigo_interno']);
    $nome = trim($_POST['nome']);
    $marca = trim($_POST['marca']);
    $tipo = trim($_POST['tipo']);
    $unidade = isset($_POST['unidade']) ? trim($_POST['unidade']) : 'unidade';
    $observacoes = trim($_POST['observacoes']);

    // Converte "15,90" -> "15.90" para o PostgreSQL
    $valor_unitario = isset($_POST['valor_unitario']) 
        ? str_replace(',', '.', $_POST['valor_unitario']) 
        : 0;

    try {
        // Verificar se código interno já existe
        $stmt = $conexao->prepare("SELECT id FROM itens WHERE codigo_interno = :codigo");
        $stmt->execute(['codigo' => $codigo_interno]);
        
        if ($stmt->fetch()) {
            $_SESSION['mensagem'] = "Erro: Já existe um item com este código interno!";
            $_SESSION['tipo_mensagem'] = "erro";
            header("Location: cadastrar_item.php");
            exit;
        }
        
        // Inserir novo item
        $stmt = $conexao->prepare("
            INSERT INTO itens (codigo_interno, nome, marca, tipo, unidade_medida, valor_unitario, observacoes) 
            VALUES (:codigo, :nome, :marca, :tipo, :unidade, :valor_unitario, :obs)
        ");
        
        $stmt->execute([
            'codigo'         => $codigo_interno,
            'nome'           => $nome,
            'marca'          => $marca,
            'tipo'           => $tipo,
            'unidade'        => $unidade,
            'valor_unitario' => $valor_unitario,
            'obs'            => $observacoes
        ]);
        
        $_SESSION['mensagem'] = "Item cadastrado com sucesso!";
        $_SESSION['tipo_mensagem'] = "sucesso";
        header("Location: cadastrar_item.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = "Erro ao cadastrar item: " . $e->getMessage();
        $_SESSION['tipo_mensagem'] = "erro";
        header("Location: cadastrar_item.php");
        exit;
    }
}

header("Location: index.php");
exit;
?>
