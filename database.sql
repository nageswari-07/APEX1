CREATE DATABASE IF NOT EXISTS task1_portfolio;
USE task1_portfolio;

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  topic VARCHAR(50) NOT NULL,
  contact_method VARCHAR(20) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contacts (name, email, phone, topic, contact_method, message)
VALUES
('Nageswari Pagidi', 'demo@example.com', '9876543210', 'portfolio', 'email', 'This is a sample contact message.');
