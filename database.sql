-- Active: 1768303293181@@localhost@5432@Smart_MVC
CREATE TABLE IF NOT EXISTS users(
  id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  UserName VARCHAR(30) NOT NULL,
  Email VARCHAR(60) NOT NULL,
  Password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS Expences_tracker(
  exp_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  user_id INT,
  -- card_id INT,
  CONSTRAINT FK_userE_id FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  -- CONSTRAINT FK_cardE_id FOREIGN KEY(card_id) REFERENCES cards(Card_id) ON DELETE CASCADE,
  Expences DECIMAL(6.2) NOT NULL,
  Date DATE NOT NULL,
  description VARCHAR(255),
  amountexp DECIMAL(10, 2) NOT NULL
);

CREATE TABLE IF NOT EXISTS Incomes_tracker(
  inc_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  user_id INT,
  -- card_id INT,
  CONSTRAINT FK_userI_id FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  -- CONSTRAINT FK_cardI_id FOREIGN KEY(card_id) REFERENCES cards(Card_id) ON DELETE CASCADE,
  Incomes DECIMAL(6.2) NOT NULL,
  Date DATE NOT NULL,
  description VARCHAR(255),
  amountexp DECIMAL(10, 2) NOT NULL
);
CREATE TABLE category_limits (
    limit_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    category_name VARCHAR(50) NOT NULL,
    monthly_limit DECIMAL(10,2) NOT NULL,
    CONSTRAINT FK_userCAT_id
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);



INSERT INTO expenses_tracker (user_id, expenses, Date, description, amountexp) VALUES
(1, 120.50, '2025-01-02', 'Groceries at supermarket', 120.50),
(1, 45.00,  '2025-01-03', 'Restaurant lunch', 45.00),
(1, 300.00, '2025-01-05', 'Monthly rent contribution', 300.00),

(2, 60.75,  '2025-01-04', 'Fuel for car', 60.75),
(2, 25.00,  '2025-01-06', 'Internet subscription', 25.00),
(2, 150.00, '2025-01-08', 'New headphones', 150.00),

(3, 80.00,  '2025-01-10', 'Electricity bill', 80.00),
(3, 35.50,  '2025-01-11', 'Taxi rides', 35.50),
(3, 200.00, '2025-01-12', 'Clothes shopping', 200.00);


SELECT * FROM users;
