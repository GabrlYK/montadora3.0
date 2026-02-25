<?php
session_start();
include "conexao.php";

// Verifica se o usuário está logado
if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
    exit();
}

// LÓGICA DE CADASTRO
if(isset($_POST['cadastrar_cliente'])){
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];

    // Prepara a query - Usando os nomes exatos das colunas da tabela acima
    $stmt = $conn->prepare("INSERT INTO clientes (nome, telefone) VALUES (?, ?)");
    
    if($stmt === false) {
        die("Erro na estrutura da tabela: " . $conn->error);
    }

    $stmt->bind_param("ss", $nome, $telefone);
    
    if($stmt->execute()){
        // Redireciona para evitar que o F5 cadastre o mesmo cliente de novo
        header("Location: clientes.php?sucesso=1");
        exit();
    } else {
        die("Erro ao salvar no banco: " . $stmt->error);
    }
}

// BUSCA DE CLIENTES (Sempre rodar após o POST para pegar os novos dados)
$clientes = $conn->query("SELECT * FROM clientes ORDER BY id_cliente DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clientes - BYD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>Gerenciamento de Clientes</header>

<div class="container">
    
    <?php if(isset($_GET['sucesso'])): ?>
        <p style="color: #28a745; background: #d4edda; padding: 10px; border-radius: 5px;">
            ✅ Cliente cadastrado com sucesso!
        </p>
    <?php endif; ?>

    <h2>Novo Cadastro</h2>
    <form method="POST" style="margin-bottom:30px; display:flex; gap:15px; flex-wrap:wrap;">
        <input type="text" name="nome" placeholder="Nome da empresa/cliente" required>
        <input type="text" name="cpf" placeholder="CPF" required>   
        <input type="text" name="telefone" placeholder="Telefone (ex: 11 99999-9999)" required>
        <button type="submit" name="cadastrar_cliente">Cadastrar</button>
    </form>

    <hr>

    <h2>Lista de Clientes Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Telefone</th>
            </tr>
        </thead>
        <tbody>
            <?php if($clientes && $clientes->num_rows > 0): ?>
                <?php while($c = $clientes->fetch_assoc()): ?>
                <tr>
                    <td><?= $c['id_cliente'] ?></td>
                    <td><?= htmlspecialchars($c['nome']) ?></td>
                    <td><?= htmlspecialchars($c['telefone']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">Nenhum cliente encontrado no banco de dados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="dashboard.php" class="btn-voltar">⬅ Voltar ao Dashboard</a>
</div>

</body>
</html>