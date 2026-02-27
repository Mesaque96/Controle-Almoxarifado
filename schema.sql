-- Schema do banco de dados PostgreSQL para Controle de Materiais
-- Execute este script no PostgreSQL

-- Criação do banco de dados (se necessário)
-- CREATE DATABASE controle_materiais;

-- Conecte ao banco: \c controle_materiais

-- Tabela de itens (cadastro de materiais)
CREATE TABLE IF NOT EXISTS itens (
    id SERIAL PRIMARY KEY,
    codigo_interno VARCHAR(50) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    marca VARCHAR(100),
    tipo VARCHAR(100) NOT NULL,
    unidade VARCHAR(20) DEFAULT 'unidade',
    observacoes TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de movimentações (entrada e saída de materiais)
CREATE TABLE IF NOT EXISTS movimentacoes (
    id SERIAL PRIMARY KEY,
    item_id INTEGER NOT NULL REFERENCES itens(id) ON DELETE CASCADE,
    tipo_movimentacao VARCHAR(10) NOT NULL CHECK (tipo_movimentacao IN ('entrada', 'saida')),
    quantidade INTEGER NOT NULL CHECK (quantidade > 0),
    data_movimentacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    observacoes TEXT,
    usuario VARCHAR(100)
);

-- Índices para melhor performance
CREATE INDEX IF NOT EXISTS idx_item_codigo ON itens(codigo_interno);
CREATE INDEX IF NOT EXISTS idx_movimentacao_item ON movimentacoes(item_id);
CREATE INDEX IF NOT EXISTS idx_movimentacao_data ON movimentacoes(data_movimentacao);

-- View para consultar estoque atual
CREATE OR REPLACE VIEW estoque_atual AS
SELECT 
    i.id,
    i.codigo_interno,
    i.nome,
    i.marca,
    i.tipo,
    i.unidade,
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
) saidas ON i.id = saidas.item_id;

-- Função para registrar entrada de materiais
CREATE OR REPLACE FUNCTION registrar_entrada(
    p_item_id INTEGER,
    p_quantidade INTEGER,
    p_observacoes TEXT DEFAULT NULL,
    p_usuario VARCHAR DEFAULT NULL
)
RETURNS VOID AS $$
BEGIN
    INSERT INTO movimentacoes (item_id, tipo_movimentacao, quantidade, observacoes, usuario)
    VALUES (p_item_id, 'entrada', p_quantidade, p_observacoes, p_usuario);
END;
$$ LANGUAGE plpgsql;

-- Função para registrar saída de materiais
CREATE OR REPLACE FUNCTION registrar_saida(
    p_item_id INTEGER,
    p_quantidade INTEGER,
    p_observacoes TEXT DEFAULT NULL,
    p_usuario VARCHAR DEFAULT NULL
)
RETURNS VOID AS $$
DECLARE
    estoque_atual INTEGER;
BEGIN
    -- Verificar estoque disponível
    SELECT COALESCE(entradas.total_entrada, 0) - COALESCE(saidas.total_saida, 0) INTO estoque_atual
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
    WHERE i.id = p_item_id;
    
    -- Verificar se há estoque suficiente
    IF COALESCE(estoque_atual, 0) < p_quantidade THEN
        RAISE EXCEPTION 'Estoque insuficiente. Estoque atual: %', COALESCE(estoque_atual, 0);
    END IF;
    
    -- Registrar saída
    INSERT INTO movimentacoes (item_id, tipo_movimentacao, quantidade, observacoes, usuario)
    VALUES (p_item_id, 'saida', p_quantidade, p_observacoes, p_usuario);
END;
$$ LANGUAGE plpgsql;


