<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Clientes</h1>
    <nav><a href="index.php">Voltar</a></nav>

    <h2>Cadastrar Cliente</h2>
    <form method="POST">
        <label>Nome:</label><input type="text" name="nome" required>
        <label>Email:</label><input type="email" name="email">
        <label>Telefone:</label><input type="text" name="telefone">
        <input type="submit" name="add" value="Cadastrar">
    </form>

    <?php
    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, email, telefone) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nome'], $_POST['email'], $_POST['telefone']]);
        header("Location: clientes.php");
    }

    $clientes = $pdo->query("SELECT * FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
    echo "<table><tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Data Cadastro</th></tr>";
    foreach ($clientes as $cliente) {
        echo "<tr><td>{$cliente['id']}</td><td>{$cliente['nome']}</td><td>{$cliente['email']}</td><td>{$cliente['telefone']}</td><td>{$cliente['data_cadastro']}</td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>