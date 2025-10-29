<?php include 'config.php'; if (!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Início</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #8b5cf6;
            --accent: #ec4899;
            --dark: #1e293b;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            color: var(--primary) !important;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            transition: all 0.3s;
            margin: 0 0.5rem;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
            transform: translateY(-2px);
        }
        
        .hero-section {
            background: white;
            border-radius: 20px;
            padding: 4rem 2rem;
            margin: 2rem 0;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            text-align: center;
        }
        
        .hero-section h1 {
            color: var(--primary);
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero-section p {
            color: #64748b;
            font-size: 1.2rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .stat-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-card h3 {
            color: var(--dark);
            font-weight: 700;
            font-size: 2.5rem;
            margin: 0;
        }
        
        .stat-card p {
            color: #64748b;
            margin: 0;
            font-weight: 500;
        }
        
        .book-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
        }
        
        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
        
        .book-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        
        .book-card-body {
            padding: 1.5rem;
        }
        
        .book-card-body h5 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .book-author {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .book-description {
            color: #64748b;
            font-size: 0.9rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .section-title {
            color: white;
            font-weight: 700;
            font-size: 2rem;
            margin: 3rem 0 1.5rem;
            text-align: center;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .action-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            text-decoration: none;
            color: var(--dark);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            color: var(--primary);
        }
        
        .action-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .action-card h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .action-card p {
            color: #64748b;
            font-size: 0.9rem;
            margin: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-book-open"></i> Biblioteca
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="livros.php"><i class="fas fa-book"></i> Livros</a></li>
                    <li class="nav-item"><a class="nav-link" href="autores.php"><i class="fas fa-pen-fancy"></i> Autores</a></li>
                    <li class="nav-item"><a class="nav-link" href="clientes.php"><i class="fas fa-users"></i> Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="entradas.php"><i class="fas fa-handshake"></i> Empréstimos</a></li>
                    <li class="nav-item"><a class="nav-link" href="devol.php"><i class="fas fa-undo"></i> Devoluções</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php?logout=1"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero-section">
            <h1><i class="fas fa-book-reader"></i> Bem-vindo à Biblioteca</h1>
            <p>Explore nosso acervo e gerencie empréstimos com facilidade</p>
        </div>

        <div class="stats-grid">
            <?php
            $totalLivros = $pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();
            $totalAutores = $pdo->query("SELECT COUNT(*) FROM autores")->fetchColumn();
            $totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
            
            // Verifica se a tabela de empréstimos existe
            try {
                $totalEmprestimos = $pdo->query("SELECT COUNT(*) FROM entradas WHERE devolvido = 0")->fetchColumn();
            } catch (PDOException $e) {
                $totalEmprestimos = 0;
            }
            ?>
            <div class="stat-card">
                <i class="fas fa-book"></i>
                <h3><?php echo $totalLivros; ?></h3>
                <p>Livros Cadastrados</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-pen-fancy"></i>
                <h3><?php echo $totalAutores; ?></h3>
                <p>Autores</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $totalClientes; ?></h3>
                <p>Clientes Ativos</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3><?php echo $totalEmprestimos; ?></h3>
                <p>Empréstimos Ativos</p>
            </div>
        </div>

        <h2 class="section-title">Acesso Rápido</h2>
        <div class="quick-actions">
            <a href="livros.php" class="action-card">
                <i class="fas fa-book"></i>
                <h4>Gerenciar Livros</h4>
                <p>Adicionar, editar e visualizar livros</p>
            </a>
            <a href="entradas.php" class="action-card">
                <i class="fas fa-handshake"></i>
                <h4>Novo Empréstimo</h4>
                <p>Registrar empréstimos de livros</p>
            </a>
            <a href="devol.php" class="action-card">
                <i class="fas fa-undo"></i>
                <h4>Devoluções</h4>
                <p>Processar devoluções de livros</p>
            </a>
            <a href="clientes.php" class="action-card">
                <i class="fas fa-user-plus"></i>
                <h4>Clientes</h4>
                <p>Gerenciar cadastro de clientes</p>
            </a>
        </div>

        <h2 class="section-title">Últimos Livros Adicionados</h2>
        <div class="row">
            <?php
            $livros = $pdo->query("SELECT livros.*, autores.nome AS autor FROM livros JOIN autores ON livros.autor_id = autores.id ORDER BY livros.id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($livros as $livro) {
                $titulo = htmlspecialchars($livro['titulo']);
                $autor = htmlspecialchars($livro['autor']);
                $descricao = htmlspecialchars($livro['descricao'] ?? 'Sem descrição disponível');
                
                echo "<div class='col-md-4 mb-4'>
                    <div class='book-card'>
                        <img src='https://via.placeholder.com/300x400/6366f1/ffffff?text=" . urlencode($titulo) . "' alt='{$titulo}'>
                        <div class='book-card-body'>
                            <h5>{$titulo}</h5>
                            <p class='book-author'><i class='fas fa-user'></i> {$autor}</p>
                            <p class='book-description'>{$descricao}</p>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>