USE the_graduates;

CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    institution_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    reference VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    donor_name VARCHAR(255) NOT NULL,
    donor_email VARCHAR(255) NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE CASCADE
) ENGINE=InnoDB;
