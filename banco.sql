-- 1. Criar o Banco de Dados
CREATE DATABASE IF NOT EXISTS byd;
USE byd;

-- 2. Tabela de Usuários (necessária para login.php e cadastro.php)
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- 3. Tabela de Peças (necessária para pecas.php e dashboard.php)
CREATE TABLE IF NOT EXISTS pecas (
    id_peca INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,        -- Preço de Venda
    preco_custo DECIMAL(10, 2) NOT NULL,  -- Preço de Custo Unitário
    quantidade INT NOT NULL DEFAULT 0
);

-- 4. Tabela de Clientes (necessária para clientes.php)
CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL
);

-- 5. Tabela de Compras (necessária para o histórico em pecas.php e balanceamento.php)
CREATE TABLE IF NOT EXISTS compras (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_peca INT NOT NULL,
    quantidade INT NOT NULL,
    valor_unitario DECIMAL(10, 2) NOT NULL,
    data_compra DATE NOT NULL,
    FOREIGN KEY (id_peca) REFERENCES pecas(id_peca) ON DELETE CASCADE
);

-- 6. Tabela de Vendas (necessária para vendas.php e balanceamento.php)
-- Observação: Adicionada a coluna 'quantidade' necessária para cálculos de lucro
CREATE TABLE IF NOT EXISTS vendas (
    id_venda INT AUTO_INCREMENT PRIMARY KEY,
    id_peca INT NOT NULL,
    id_cliente INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    data_venda DATE NOT NULL,
    FOREIGN KEY (id_peca) REFERENCES pecas(id_peca) ON DELETE CASCADE,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE
);



select * from clientes;

CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL
);

ALTER TABLE clientes MODIFY cpf VARCHAR(20) NULL;
