<?php include 'config.php'; if (!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Empréstimos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Empréstimos</h1>
    <nav><a href="index.php">Voltar</a></nav>

    <h2>Alugar Livro</h2>
    <form method="POST">
        <label>Livro:</label><select name="livro_id" required>
            <?php $livros = $pdo->query("SELECT * FROM livros")->fetchAll(); foreach ($livros as $l) echo "<option value='{$l['id']}'>{$l['titulo']}</option>"; ?>
        </select>
        <label>Cliente:</label><select name="cliente_id" required>
            <?php $clientes = $pdo->query("SELECT * FROM clientes")->fetchAll(); foreach ($clientes as $c) echo "<option value='{$c['id']}'>{$c['nome']}</option>"; ?>
        </select>
        <label>Data Empréstimo:</label><input type="date" name="data_emprestimo" value="<?php echo date('Y-m-d'); ?>" required>
        <label>Data Devolução Prevista:</label><input type="date" name="data_devolucao_prevista" required>
        <label>Preço (R$):</label><input type="number" step="0.01" name="preco" required>
        <input type="submit" name="save" value="Alugar" class="btn">
    </form>

    <?php
    if (isset($_POST['save'])) {
        $stmt = $pdo->prepare("INSERT INTO emprestimos (livro_id, cliente_id, data_emprestimo, data_devolucao_prevista, preco) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['livro_id'], $_POST['cliente_id'], $_POST['data_emprestimo'], $_POST['data_devolucao_prevista'], $_POST['preco']]);
        header("Location: entradas.php");
    }

    $emprestimos = $pdo->query("SELECT emprestimos.*, livros.titulo AS livro, clientes.nome AS cliente FROM emprestimos JOIN livros ON emprestimos.livro_id = livros.id JOIN clientes ON emprestimos.cliente_id = clientes.id")->fetchAll(PDO::FETCH_ASSOC);
    echo "<table><tr><th>Livro</th><th>Cliente</th><th>Data Empréstimo</th><th>Data Prevista</th><th>Preço</th></tr>";
    foreach ($emprestimos as $emp) {
        echo "<tr><td>{$emp['livro']}</td><td>{$emp['cliente']}</td><td>{$emp['data_emprestimo']}</td><td>{$emp['data_devolucao_prevista']}</td><td>R$ {$emp['preco']}</td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>