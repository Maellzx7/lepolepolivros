CREATE DATABASE IF NOT EXISTS biblioteca;
USE biblioteca;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE autores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    data_nascimento DATE,
    nacionalidade VARCHAR(100)
);

CREATE TABLE livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor_id INT,
    ano_publicacao INT,
    genero VARCHAR(100),
    descricao TEXT,
    FOREIGN KEY (autor_id) REFERENCES autores(id)
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    telefone VARCHAR(20),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE emprestimos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livro_id INT,
    cliente_id INT,
    data_emprestimo DATE NOT NULL,
    data_devolucao_prevista DATE NOT NULL,
    preco DECIMAL(10,2) DEFAULT 0.00,
    FOREIGN KEY (livro_id) REFERENCES livros(id),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE devolucoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emprestimo_id INT,
    data_devolucao_real DATE NOT NULL,
    FOREIGN KEY (emprestimo_id) REFERENCES emprestimos(id)
);

INSERT INTO usuarios (username, password, email) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');

INSERT INTO autores (nome, data_nascimento, nacionalidade) VALUES 
('Miguel de Cervantes', '1547-09-29', 'Espanhol'),
('George Orwell', '1903-06-25', 'Britânico'),
('J.R.R. Tolkien', '1892-01-03', 'Britânico');

INSERT INTO livros (titulo, autor_id, ano_publicacao, genero, descricao) VALUES 
('Dom Quixote', 1, 1605, 'Romance', 'Uma aventura épica de um cavaleiro louco.'),
('1984', 2, 1949, 'Distopia', 'Uma distopia sobre vigilância e liberdade.'),
('O Senhor dos Anéis', 3, 1954, 'Fantasia', 'A jornada de Frodo contra o mal.');