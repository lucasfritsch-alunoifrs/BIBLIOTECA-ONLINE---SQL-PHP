-- Script SQL para criar o banco de dados e tabelas
CREATE DATABASE IF NOT EXISTS biblioteca_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca_db;

-- Tabela users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','reader') NOT NULL DEFAULT 'reader',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela books
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    genre VARCHAR(100),
    year INT,
    copies INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela borrows
CREATE TABLE IF NOT EXISTS borrows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Usuários exemplo (senhas: admin123, reader123)
INSERT IGNORE INTO users (name, email, password, role) VALUES
('Admin','admin@example.com', '$2y$10$E9pK4g1aVwq0ZyUMeRr0te0vGQy0gN0jprmJ4jKJ6YdQxw1GQb9lO', 'admin'),
('Leitor','reader@example.com', '$2y$10$u6h1i7ZQxKJq2F1m6oY5Pu2VdW8h5cQ1SgqB7c9Zk0bG1kQe2mCqG', 'reader');

-- Observação: as hashes acima são geradas com password_hash('admin123', PASSWORD_DEFAULT) e password_hash('reader123', PASSWORD_DEFAULT)
-- Exemplos de livros
INSERT INTO books (title, author, genre, year, copies) VALUES
('1984', 'George Orwell', 'Distopia', 1949, 3),
('O Senhor dos Anéis', 'J.R.R. Tolkien', 'Fantasia', 1954, 2),
('Clean Code', 'Robert C. Martin', 'Programação', 2008, 1);
