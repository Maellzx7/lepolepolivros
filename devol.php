<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Devoluções</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Devoluções</h1>
    <nav><a href="index.php">Voltar</a></nav>

    <h2>Adicionar/Editar Devolução</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo isset($_GET['edit']) ? $_GET['edit'] : ''; ?>">
        <label>Empréstimo:</label><select name="emprestimo_id" required>
            <?php $emprestimos = $pdo->query("SELECT emprestimos.id, livros.titulo AS livro, clientes.nome AS cliente FROM emprestimos JOIN livros ON emprestimos.livro_id = livros.id JOIN clientes ON emprestimos.cliente_id = clientes.id")->fetchAll(); foreach ($emprestimos as $e) echo "<option value='{$e['id']}' " . (isset($_GET['edit']) && $pdo->query("SELECT emprestimo_id FROM devolucoes WHERE id = {$_GET['edit']}")->fetchColumn() == $e['id'] ? 'selected' : '') . ">{$e['livro']} - {$e['cliente']}</option>"; ?>
        </select>
        <label>Data Devolução Real:</label><input type="date" name="data_devolucao_real" value="<?php echo isset($_GET['edit']) ? $pdo->query("SELECT data_devolucao_real FROM devolucoes WHERE id = {$_GET['edit']}")->fetchColumn() : date('Y-m-d'); ?>" required>
        <input type="submit" name="save" value="<?php echo isset($_GET['edit']) ? 'Editar' : 'Adicionar'; ?>">
    </form>

    <?php
    if (isset($_POST['save'])) {
        if ($_POST['id']) {
            $stmt = $pdo->prepare("UPDATE devolucoes SET emprestimo_id = ?, data_devolucao_real = ? WHERE id = ?");
            $stmt->execute([$_POST['emprestimo_id'], $_POST['data_devolucao_real'], $_POST['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO devolucoes (emprestimo_id, data_devolucao_real) VALUES (?, ?)");
            $stmt->execute([$_POST['emprestimo_id'], $_POST['data_devolucao_real']]);
        }
        header("Location: devol.php");
    }

    $devolucoes = $pdo->query("SELECT devolucoes.*, livros.titulo AS livro, clientes.nome AS cliente FROM devolucoes JOIN emprestimos ON devolucoes.emprestimo_id = emprestimos.id JOIN livros ON emprestimos.livro_id = livros.id JOIN clientes ON emprestimos.cliente_id = clientes.id")->fetchAll(PDO::FETCH_ASSOC);
    echo "<table><tr><th>ID</th><th>Livro</th><th>Cliente</th><th>Data Devolução Real</th><th>Ações</th></tr>";
    foreach ($devolucoes as $dev) {
        echo "<tr><td>{$dev['id']}</td><td>{$dev['livro']}</td><td>{$dev['cliente']}</td><td>{$dev['data_devolucao_real']}</td>
        <td><a href='?edit={$dev['id']}'><button>Editar</button></a> <a href='?delete={$dev['id']}'><button>Excluir</button></a></td></tr>";
    }
    echo "</table>";

    if (isset($_GET['delete'])) {
        $pdo->prepare("DELETE FROM devolucoes WHERE id = ?")->execute([$_GET['delete']]);
        header("Location: devol.php");
    }
    ?>
</body>
</html>