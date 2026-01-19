CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50),
    password VARCHAR(50),
    name VARCHAR(100),
    status ENUM('active','blocked')
);

CREATE TABLE balances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    currency ENUM('EUR','USD','RUB'),
    amount DECIMAL(10,2),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE bets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    amount DECIMAL(10,2),
    coefficient DECIMAL(5,2),
    status ENUM('pending','win','lose'),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (login, password, name, status)
VALUES ('user', '123', 'Test User', 'active');

INSERT INTO balances (user_id, currency, amount)
VALUES (1, 'EUR', 1000.00);