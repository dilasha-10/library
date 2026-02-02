CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author_id INT NOT NULL,
    category_id INT NOT NULL,
    year INT NOT NULL,
    FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE RESTRICT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

-- Sample data
INSERT INTO authors (name) VALUES ('J.K. Rowling'), ('George Orwell'), ('J.R.R. Tolkien');
INSERT INTO categories (name) VALUES ('Fantasy'), ('Dystopian'), ('Adventure');
INSERT INTO books (title, author_id, category_id, year) VALUES
('Harry Potter and the Philosopher\'s Stone', 1, 1, 1997),
('1984', 2, 2, 1949),
('The Hobbit', 3, 3, 1937);