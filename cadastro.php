<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome  = $conn->real_escape_string($_POST["nome"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO clientes (nome, email, senha) 
            VALUES ('$nome', '$email', '$senha')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Cadastro realizado com sucesso!');
                window.location.href='clientes.php';
              </script>";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
</head>
<body>

<h2>Cadastro de Cliente</h2>

<form method="POST">
    Nome: <br>
    <input type="text" name="nome" required><br><br>

    Email: <br>
    <input type="email" name="email" required><br><br>

    Senha: <br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">Cadastrar</button>
</form>

</body>
</html>