<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Materiais</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container container-shake">
        <h1 class="titulo-animado">
    <span>C</span>
    <span>O</span>
    <span>N</span>
    <span>T</span>
    <span>R</span>
    <span>O</span>
    <span>L</span>
    <span>E</span>

    <span class="espaco"></span>

    <span>D</span>
    <span>E</span>

    <span class="espaco"></span>

    <span>M</span>
    <span>A</span>
    <span>T</span>
    <span>E</span>
    <span>R</span>
    <span>I</span>
    <span>A</span>
    <span>I</span>
    <span>S</span>
</h1>
        
        <div class="menu">
            <a href="cadastrar_item.php" class="menu-item">
                <div class="menu-icon">📦</div>
                <div class="menu-text">
                    <h3>Cadastrar Item</h3>
                    <p>Cadastre novos materiais com marca, código e tipo</p>
                </div>
            </a>
            
            <a href="entrada_material.php" class="menu-item">
                <div class="menu-icon">➕</div>
                <div class="menu-text">
                    <h3>Entrada de Material</h3>
                    <p>Registre a entrada de materiais no estoque</p>
                </div>
            </a>
            
            <a href="saida_material.php" class="menu-item">
                <div class="menu-icon">➖</div>
                <div class="menu-text">
                    <h3>Saída de Material</h3>
                    <p>Registre saídas/consumo de materiais</p>
                </div>
            </a>
            
            <a href="consultar.php" class="menu-item">
                <div class="menu-icon">🔍</div>
                <div class="menu-text">
                    <h3>Consultar Item</h3>
                    <p>Consulte histórico completo do item</p>
                </div>
            </a>
            <a href="relatorios.php" class="menu-item">
                <div class="menu-icon">📈</div>
                <div class="menu-text">
                    <h3>Relatórios</h3>
                    <p>Valor consumido por período</p>
                </div>
            </a>
    </div>
    </div>
</body>
</html>
