-- 3. Table for Unhashed Password Demo (Login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50) -- VULNERABLE: Storing password as plain text
);

-- Insert users with plain text passwords
INSERT INTO users (username, password) VALUES 
('admin', 'admin123'),
('ali.ahmed', 'whiteRavens2025'),
('dr.sarah', 'aast_secure_pass');