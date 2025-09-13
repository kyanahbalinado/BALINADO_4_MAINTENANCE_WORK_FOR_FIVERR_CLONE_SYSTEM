DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role ENUM('client','freelancer') NOT NULL
);

-- Insert 5 clients
INSERT INTO users (name, role) VALUES
('Client One', 'client'),
('Client Two', 'client'),
('Client Three', 'client'),
('Client Four', 'client'),
('Client Five', 'client');

-- Insert 2 freelancers
INSERT INTO users (name, role) VALUES
('Freelancer John', 'freelancer'),
('Freelancer Mary', 'freelancer');

DROP TABLE IF EXISTS proposals;
CREATE TABLE proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    freelancer_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert 2 proposals for Freelancer John
INSERT INTO proposals (freelancer_id, title, description) VALUES
((SELECT id FROM users WHERE name='Freelancer John'),
 'Build a Portfolio Website',
 'I will design and develop a modern, responsive portfolio website.'),
((SELECT id FROM users WHERE name='Freelancer John'),
 'E-commerce Store Setup',
 'I will set up a secure and scalable online shop with payment integration.');

-- Insert 3 proposals for Freelancer Mary
INSERT INTO proposals (freelancer_id, title, description) VALUES
((SELECT id FROM users WHERE name='Freelancer Mary'),
 'Mobile App Development',
 'I will build a cross-platform mobile app for Android and iOS.'),
((SELECT id FROM users WHERE name='Freelancer Mary'),
 'SEO Optimization',
 'I will optimize your website for Google rankings and better visibility.'),
((SELECT id FROM users WHERE name='Freelancer Mary'),
 'Logo & Branding Package',
 'I will create a professional logo and full branding package for your business.');


DROP TABLE IF EXISTS offers;
CREATE TABLE offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    proposal_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_offer (client_id, proposal_id) -- Prevent duplicate offers per proposal
);
