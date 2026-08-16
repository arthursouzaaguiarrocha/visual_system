-- Visual System - Esquema do banco de dados
-- Codificação recomendada: utf8mb4

CREATE DATABASE IF NOT EXISTS visual_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE visual_system;

-- ============================
-- Usuários
-- ============================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================
-- Matérias-primas
-- ============================
CREATE TABLE IF NOT EXISTS materias_primas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    unidade_medida VARCHAR(20) NOT NULL COMMENT 'kg, g, l, ml, un, m, etc.',
    custo_unitario DECIMAL(12,4) NOT NULL DEFAULT 0,
    estoque_atual DECIMAL(12,4) NOT NULL DEFAULT 0,
    estoque_minimo DECIMAL(12,4) NOT NULL DEFAULT 0,
    fornecedor VARCHAR(150) DEFAULT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================
-- Produtos
-- ============================
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT DEFAULT NULL,
    custo_mao_de_obra DECIMAL(12,4) NOT NULL DEFAULT 0 COMMENT 'Custo de mão de obra por unidade produzida',
    custo_fixo_rateado DECIMAL(12,4) NOT NULL DEFAULT 0 COMMENT 'Custos fixos/indiretos rateados por unidade',
    margem_lucro DECIMAL(6,2) NOT NULL DEFAULT 0 COMMENT 'Margem de lucro em % sobre o custo total',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Composição do produto (ficha técnica / BOM - Bill of Materials)
CREATE TABLE IF NOT EXISTS produto_materiais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    materia_prima_id INT NOT NULL,
    quantidade DECIMAL(12,4) NOT NULL,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_prima_id) REFERENCES materias_primas(id) ON DELETE RESTRICT,
    UNIQUE KEY uq_produto_material (produto_id, materia_prima_id)
) ENGINE=InnoDB;

-- ============================
-- Orçamentos (Quotes)
-- ============================
CREATE TABLE IF NOT EXISTS orcamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    cliente_nome VARCHAR(150) NOT NULL,
    cliente_email VARCHAR(150) DEFAULT NULL,
    cliente_telefone VARCHAR(30) DEFAULT NULL,
    validade_dias INT NOT NULL DEFAULT 15,
    status ENUM('rascunho','enviado','aprovado','recusado','expirado') NOT NULL DEFAULT 'rascunho',
    observacoes TEXT DEFAULT NULL,
    valor_total DECIMAL(14,2) NOT NULL DEFAULT 0,
    criado_por INT DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (criado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orcamento_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orcamento_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade DECIMAL(12,4) NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(14,4) NOT NULL COMMENT 'Preço praticado no momento do orçamento (snapshot)',
    subtotal DECIMAL(14,2) NOT NULL,
    FOREIGN KEY (orcamento_id) REFERENCES orcamentos(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================
-- Contas a pagar
-- ============================
CREATE TABLE IF NOT EXISTS contas_pagar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(200) NOT NULL,
    fornecedor VARCHAR(150) DEFAULT NULL,
    categoria VARCHAR(80) DEFAULT NULL,
    valor DECIMAL(14,2) NOT NULL,
    data_emissao DATE NOT NULL,
    data_vencimento DATE NOT NULL,
    data_pagamento DATE DEFAULT NULL,
    status ENUM('pendente','pago','atrasado','cancelado') NOT NULL DEFAULT 'pendente',
    observacoes TEXT DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================
-- Contas a receber
-- ============================
CREATE TABLE IF NOT EXISTS contas_receber (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(200) NOT NULL,
    cliente VARCHAR(150) DEFAULT NULL,
    orcamento_id INT DEFAULT NULL COMMENT 'Vínculo opcional com o orçamento que originou a receita',
    valor DECIMAL(14,2) NOT NULL,
    data_emissao DATE NOT NULL,
    data_vencimento DATE NOT NULL,
    data_recebimento DATE DEFAULT NULL,
    status ENUM('pendente','recebido','atrasado','cancelado') NOT NULL DEFAULT 'pendente',
    observacoes TEXT DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (orcamento_id) REFERENCES orcamentos(id) ON DELETE SET NULL
) ENGINE=InnoDB;
