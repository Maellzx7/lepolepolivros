<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Autores</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Autores</h1>
    <nav><a href="index.php">Voltar</a></nav>

    <h2>Adicionar Autor</h2>
    <form method="POST">
        <label>Nome:</label><input type="text" name="nome" required>
        <label>Data de Nascimento:</label><input type="date" name="data_nascimento">
        <label>Nacionalidade:</label><input type="text" name="nacionalidade">
        <input type="submit" name="add" value="Adicionar">
    </form>

    <?php
    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO autores (nome, data_nascimento, nacionalidade) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nome'], $_POST['data_nascimento'], $_POST['nacionalidade']]);
        header("Location: autores.php");
    }

    $autores = $pdo->query("SELECT * FROM autores")->fetchAll(PDO::FETCH_ASSOC);
    echo "<table><tr><th>ID</th><th>Nome</th><th>Data Nascimento</th><th>Nacionalidade</th><th>Ações</th></tr>";
    foreach ($autores as $autor) {
        echo "<tr><td>{$autor['id']}</td><td>{$autor['nome']}</td><td>{$autor['data_nascimento']}</td><td>{$autor['nacionalidade']}</td>
        <td><a href='?delete={$autor['id']}'><button>Excluir</button></a></td></tr>";
    }
    echo "</table>";

    if (isset($_GET['delete'])) {
        $pdo->prepare("DELETE FROM autores WHERE id = ?")->execute([$_GET['delete']]);
        header("Location: autores.php");
    }
    ?>
</body>
</html>