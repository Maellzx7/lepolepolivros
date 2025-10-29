<?php include 'config.php'; if (!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Livros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Biblioteca</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="autores.php">Autores</a>
                <a class="nav-link" href="clientes.php">Clientes</a>
                <a class="nav-link" href="entradas.php">Empréstimos</a>
                <a class="nav-link" href="devol.php">Devoluções</a>
                <a class="nav-link" href="login.php?logout=1">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h1>Gerenciar Livros</h1>
        <form method="POST" class="mb-4">
            <div class="row">
                <div class="col-md-3"><input type="text" name="titulo" class="form-control" placeholder="Título" required></div>
                <div class="col-md-3"><select name="autor_id" class="form-control" required>
                    <?php $autores = $pdo->query("SELECT * FROM autores")->fetchAll(); foreach ($autores as $a) echo "<option value='{$a['id']}'>{$a['nome']}</option>"; ?>
                </select></div>
                <div class="col-md-2"><input type="number" name="ano" class="form-control" placeholder="Ano"></div>
                <div class="col-md-2"><input type="text" name="genero" class="form-control" placeholder="Gênero"></div>
                <div class="col-md-2"><button type="submit" name="add" class="btn btn-success">Adicionar</button></div>
            </div>
        </form>
        <?php
        if (isset($_POST['add'])) {
            $stmt = $pdo->prepare("INSERT INTO livros (titulo, autor_id, ano_publicacao, genero) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_POST['titulo'], $_POST['autor_id'], $_POST['ano'], $_POST['genero']]);
            header("Location: livros.php");
        }
        $livros = $pdo->query("SELECT livros.*, autores.nome AS autor FROM livros JOIN autores ON livros.autor_id = autores.id")->fetchAll(PDO::FETCH_ASSOC);
        echo "<table class='table table-striped'><tr><th>Título</th><th>Autor</th><th>Ano</th><th>Gênero</th><th>Ações</th></tr>";
        foreach ($livros as $livro) {
            echo "<tr><td>{$livro['titulo']}</td><td>{$livro['autor']}</td><td>{$livro['ano_publicacao']}</td><td>{$livro['genero']}</td>
            <td><a href='?delete={$livro['id']}' class='btn btn-danger btn-sm'>Excluir</a></td></tr>";
        }
        echo "</table>";
        if (isset($_GET['delete'])) {
            $pdo->prepare("DELETE FROM livros WHERE id = ?")->execute([$_GET['delete']]);
            header("Location: livros.php");
        }
        ?>
    </div>
</body>
</html>