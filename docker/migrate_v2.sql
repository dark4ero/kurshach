ALTER TABLE users MODIFY role ENUM('client','staff','admin') NOT NULL DEFAULT 'client';
ALTER TABLE users ADD COLUMN contact VARCHAR(160) DEFAULT '' AFTER full_name;
ALTER TABLE inquiries ADD COLUMN user_id INT NULL AFTER id;
ALTER TABLE reviews ADD COLUMN user_id INT NULL AFTER id;
INSERT IGNORE INTO users (username, full_name, contact, password_hash, role) VALUES
('client', 'Ольга Морозова', '+7 (916) 555-22-33', '$2y$12$E1/gjpPPbZOzvL.QloJhSemT1.v3wusjf2pXTNNkLNZY6xnxmqOA6', 'client');
