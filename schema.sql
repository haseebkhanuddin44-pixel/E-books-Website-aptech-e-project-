-- Ensure all inputs are sanitized and tables support modern features
CREATE DATABASE IF NOT EXISTS global_publisher_db;
USE global_publisher_db;

-- Set Timezone to UTC for synchronization
SET time_zone = '+00:00';

-- Users Table: Added status and more membership granularity
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    membership_level ENUM('Guest', 'Standard', 'Premium', 'Admin') DEFAULT 'Standard',
    status ENUM('Active', 'Suspended') DEFAULT 'Active',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Books Table: Added stock and enhanced descriptions
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category ENUM('Comics', 'GK', 'Literature', 'Academic', 'Fiction') NOT NULL,
    brief_description TEXT,
    detailed_description TEXT,
    cover_image VARCHAR(255) DEFAULT 'default_cover.jpg',
    type ENUM('PDF', 'CD', 'Hard Copy') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    weight DECIMAL(10, 2) DEFAULT 0.00,
    subscription_fee DECIMAL(10, 2) DEFAULT 0.00,
    file_path VARCHAR(255), -- Secure path for PDF
    stock_count INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB;

-- Orders Table: Enhanced status and location tracking
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    order_type ENUM('Purchase', 'Subscription') NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Paid', 'Shipped', 'Delivered') DEFAULT 'Pending',
    payment_method ENUM('Credit Card', 'DD', 'Cheque', 'VPP') NOT NULL,
    shipping_address TEXT,
    shipping_location VARCHAR(100), -- For cost calculation
    shipping_cost DECIMAL(10, 2) DEFAULT 0.00,
    total_amount DECIMAL(10, 2) NOT NULL,
    order_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_timestamp DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Reviews Table: New Feature
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Wishlist Table: New Feature
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wish (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Competitions Table
CREATE TABLE IF NOT EXISTS competitions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('Essay', 'Story') NOT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    rules TEXT,
    prizes TEXT,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- Submissions Table: Track access for the 3-hour rule
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comp_id INT NOT NULL,
    user_id INT NOT NULL,
    entry_text TEXT,
    file_path VARCHAR(255),
    time_accessed TIMESTAMP NULL,
    time_submitted TIMESTAMP NULL,
    status ENUM('Draft', 'Submitted', 'Expired') DEFAULT 'Draft',
    FOREIGN KEY (comp_id) REFERENCES competitions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample Data
INSERT INTO users (name, email, password, membership_level) VALUES 
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin'), -- password: password
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Premium'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Standard');

INSERT INTO books (title, author, category, brief_description, detailed_description, type, price, weight, stock_count, file_path, cover_image, is_featured) VALUES 
('The Galactic Odyssey', 'A. Starwalker', 'Fiction', 'A journey across the stars.', 'The Galactic Odyssey is an epic space opera...', 'Hard Copy', 29.99, 1.2, 50, NULL, 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&q=80&w=800', TRUE),
('Python for Chronomancers', 'Dr. Time', 'Academic', 'Code your way through time.', 'Master the art of temporal programming...', 'PDF', 49.99, 0, 100, 'uploads/pdfs/sample_ebook.pdf', 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&q=80&w=800', TRUE),
('Legend of the Silver Mask', 'C. Wayne', 'Comics', 'Who is the man behind the mask?', 'In the dark streets of Neo-Gotham...', 'CD', 15.50, 0.3, 200, NULL, 'https://images.unsplash.com/photo-1588497859490-85d1c17db96d?auto=format&fit=crop&q=80&w=800', FALSE),
('World History: The Unspoken Truths', 'Historian X', 'GK', 'What they didn\'t teach you.', 'A deep dive into the forgotten events...', 'Hard Copy', 35.00, 2.5, 30, NULL, 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?auto=format&fit=crop&q=80&w=800', FALSE),
('Advanced Python Mastery', 'Guido Van Ross', 'Academic', 'Master the depths of Python programming.', 'This comprehensive guide covers decorators...', 'PDF', 55.00, 0, 500, 'uploads/pdfs/python_mastery.pdf', 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=800', TRUE),
('Secrets of Ancient Rome', 'Dr. Marcus Aurelius', 'Literature', 'Uncovering the hidden history.', 'Explore the daily lives...', 'PDF', 19.99, 0, 300, 'uploads/pdfs/ancient_secrets.pdf', 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&q=80&w=800', FALSE),
('Digital Alchemy', 'Linus T.', 'Academic', 'The science of modern software engineering.', 'Learn how to turn raw code into gold...', 'PDF', 42.50, 0, 450, 'uploads/pdfs/sample_ebook.pdf', 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=800', FALSE),
('The Art of Minimalism', 'S. Zen', 'Literature', 'Less is more in the modern age.', 'Discover the philosophical and practical foundations...', 'Hard Copy', 24.50, 0.8, 120, NULL, 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&q=80&w=800', FALSE),
('Quantum Mechanics for Poets', 'Dr. Niels B.', 'Academic', 'Physics explained through metaphor.', 'A beautiful exploration of the quantum world...', 'PDF', 29.00, 0, 1000, 'uploads/pdfs/sample_ebook.pdf', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=800', FALSE),
('Neo-Tokyo: 2099', 'K. Akira', 'Comics', 'A cyberpunk masterpiece.', 'The city never sleeps...', 'CD', 18.99, 0.4, 150, NULL, 'https://images.unsplash.com/photo-1514516369414-7977735a57ad?auto=format&fit=crop&q=80&w=800', FALSE),
('Gastronomy of the Future', 'Chef Elara', 'GK', 'What we will eat tomorrow.', 'From lab-grown steaks...', 'Hard Copy', 39.99, 1.5, 45, NULL, 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&q=80&w=800', FALSE),
('The Silent Echo', 'M. Nightingale', 'Fiction', 'A haunting mystery.', 'When a lighthouse keeper disappears...', 'Hard Copy', 22.00, 1.0, 85, NULL, 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&q=80&w=800', FALSE),
('Medieval Siege Engines', 'Sir Balin', 'GK', 'The engineering of ancient warfare.', 'Detailed diagrams...', 'PDF', 15.00, 0, 500, 'uploads/pdfs/sample_ebook.pdf', 'https://images.unsplash.com/photo-1447069387593-a5de0862481e?auto=format&fit=crop&q=80&w=800', FALSE);


-- Sample Reviews
INSERT INTO reviews (user_id, book_id, rating, comment) VALUES 
(2, 1, 5, 'An absolute masterpiece of science fiction!'),
(3, 1, 4, 'Very engaging, though the middle part was a bit slow.'),
(2, 2, 5, 'The best Python book I have ever read.'),
(3, 5, 5, 'Incredible technical depth.');

INSERT INTO competitions (title, type, start_date, end_date, rules, prizes) VALUES 
('Spring Essay Challenge', 'Essay', NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 'Write a 1000-word essay on the future of AI in literature. 3-hour time limit applies once started.', '1st Prize: $500, 2nd Prize: $200'),
('Short Story Marathon', 'Story', NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 'Submit a 2000-word short story in the genre of Cyberpunk.', 'Winner gets a publishing contract for their next 3 stories.');

-- Mock a submission to show a winner on the home page
INSERT INTO submissions (comp_id, user_id, entry_text, time_accessed, time_submitted, status) VALUES 
(1, 2, 'The digital pen is mightier than the sword...', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 23 HOUR), 'Submitted');

-- Mock orders for the user (John Doe / ID 2) to test downloads in dashboard
INSERT INTO orders (user_id, book_id, shipping_address, payment_method, shipping_cost, total_amount, status, payment_timestamp, order_type) VALUES 
(2, 5, 'Digital Delivery', 'Credit Card', 0.00, 55.00, 'Paid', NOW(), 'Purchase'),
(2, 6, 'Digital Delivery', 'Credit Card', 0.00, 19.99, 'Paid', NOW(), 'Purchase');
