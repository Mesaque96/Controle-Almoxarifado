<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Item</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Cadastrar Novo Item</h1>
        
        <form action="salvar_cadastro.php" method="POST" class="form-cadastro">
            <div class="form-group">
                <label for="codigo_interno">Código Interno *</label>
                <input type="text" id="codigo_interno" name="codigo_interno" required 
                       placeholder="Ex: MAT-001" autocomplete="off">
            </div>
            
            <div class="form-group">
                <label for="nome">Nome do Item *</label>
                <input type="text" id="nome" name="nome" required 
                       placeholder="Ex: Toner HP LaserJet 1020">
            </div>
            
            <div class="form-group">
                <label for="marca">Marca *</label>
                <input type="text" id="marca" name="marca" required 
                       placeholder="Ex: HP, Dell, Canon">
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" required>
                    <option value="">Selecione o tipo</option>
                    <option value="Toner">Toner</option>
                    <option value="Tinta">Tinta</option>
                    <option value="Papel">Papel</option>
                    <option value="Teclado">Teclado</option>
                    <option value="Mouse">Mouse</option>
                    <option value="Mouse Pad">Mouse Pad</option>
                    <option value="Cilindro de Impressora">Cilindro de Impressora</option>
                    <option value="Cabo">Cabo</option>
                    <option value="Adaptador">Adaptador</option>
                    <option value="Cartucho">Cartucho</option>
                    <option value="Outro">Outro</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="unidade">Unidade de Medida</label>
                <select id="unidade" name="unidade">
                    <option value="unidade" selected>Unidade</option>
                    <option value="caixa">Caixa</option>
                    <option value="pacote">Pacote</option>
                    <option value="fardo">Fardo</option>
                    <option value="kit">Kit</option>
                </select>
            </div>
                        <div class="form-group">
                <label for="valor_unitario">Valor unitário (R$) *</label>
                <input 
                    type="number" 
                    id="valor_unitario" 
                    name="valor_unitario" 
                    step="0.01" 
                    min="0" 
                    required
                    placeholder="Ex: 15,90">
            </div>
            
            <div class="form-group">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes" rows="4" 
                          placeholder="Informações adicionais sobre o item"></textarea>
            </div>
            
            <div class="form-buttons">
                <button type="submit" class="btn-primary">Salvar Item</button>
                <a href="index.php" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>


