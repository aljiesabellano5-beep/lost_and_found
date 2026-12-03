-- Lost and Found Management System
-- Import this file in phpMyAdmin (Import tab) or run: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS lost_and_found;
USE lost_and_found;

CREATE TABLE IF NOT EXISTS users (
    user_id      INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(100) NOT NULL,
    email        VARCHAR(100) NOT NULL,
    phone_number VARCHAR(30)  NOT NULL,
    user_type    VARCHAR(30)  NOT NULL
);

CREATE TABLE IF NOT EXISTS lost_items (
    item_id       INT AUTO_INCREMENT PRIMARY KEY,
    item_name     VARCHAR(100) NOT NULL,
    description   TEXT,
    category      VARCHAR(50)  NOT NULL,
    location_lost VARCHAR(150) NOT NULL,
    date_lost     DATE         NOT NULL,
    status        ENUM('Lost','Found','Claimed') NOT NULL DEFAULT 'Lost'
);

CREATE TABLE IF NOT EXISTS claims (
    claim_id          INT AUTO_INCREMENT PRIMARY KEY,
    item_id           INT NOT NULL,
    user_id           INT NOT NULL,
    claim_date        DATE NOT NULL,
    claim_description TEXT,
    claim_status      ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (item_id) REFERENCES lost_items(item_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Sample data (optional, you can delete these lines)
INSERT INTO users (full_name, email, phone_number, user_type) VALUES
('Juan Dela Cruz', 'juan@example.com', '09171234567', 'Student'),
('Maria Santos', 'maria@example.com', '09181234567', 'Staff');

INSERT INTO lost_items (item_name, description, category, location_lost, date_lost, status) VALUES
('Black Wallet', 'Leather wallet with school ID inside', 'Wallet', 'Library', CURDATE(), 'Found'),
('Blue Umbrella', 'Large blue umbrella with wooden handle', 'Other', 'Cafeteria', CURDATE(), 'Lost');

INSERT INTO claims (item_id, user_id, claim_date, claim_description, claim_status) VALUES
(1, 1, CURDATE(), 'This is my wallet. It has my student ID inside.', 'Pending');
