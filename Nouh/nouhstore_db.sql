-- ============================================================
-- Nouh Store — Minimalist DB Schema
-- ============================================================
DROP DATABASE IF EXISTS nouhstore_db;
CREATE DATABASE nouhstore_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nouhstore_db;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    phone      VARCHAR(20)  DEFAULT NULL,
    address    TEXT         DEFAULT NULL,
    role       ENUM('user','admin') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50)  DEFAULT 'bi-tag'
);

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200) NOT NULL,
    description TEXT         NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    offer       DECIMAL(10,2) NOT NULL,
    stock       INT           DEFAULT 0,
    category_id INT,
    image       VARCHAR(255)  DEFAULT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT DEFAULT 1,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);

CREATE TABLE orders (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    subtotal     DECIMAL(10,2) NOT NULL,
    tax          DECIMAL(10,2) NOT NULL,
    shipping     DECIMAL(10,2) NOT NULL,
    total        DECIMAL(10,2) NOT NULL,
    address      TEXT          NOT NULL,
    status       ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    payment_ref  VARCHAR(100)  DEFAULT NULL,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT,
    title      VARCHAR(200)  NOT NULL,
    quantity   INT           NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Users
INSERT INTO users (name, email, password, role) VALUES
('Nouh Atanan', 'nouh@nouhstore.com', 'nouh123', 'admin'),
('Client Test', 'client@nouhstore.com', 'client123', 'user');

-- Categories
INSERT INTO categories (name, icon) VALUES
('Tech', 'bi-laptop'),
('Décoration', 'bi-lamp'),
('Apparel', 'bi-universal-access'),
('Accessoires', 'bi-watch');

-- Products
INSERT INTO products (title, description, price, offer, stock, category_id, image) VALUES
('Clavier Mécanique Minimaliste', 'Clavier sans fil blanc, switches silencieux.', 1200, 990, 15, 1, 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=600&h=600&fit=crop'),
('Lampe de Bureau LED', 'Design épuré en aluminium brossé.', 800, 650, 20, 2, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=600&h=600&fit=crop'),
('T-shirt Essentiel Coton', 'Coton bio épais, coupe droite parfaite.', 350, 290, 50, 3, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=600&fit=crop'),
('Montre Minimaliste Noire', 'Cadran noir mat, bracelet cuir vegan.', 1500, 1200, 10, 4, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&h=600&fit=crop');
