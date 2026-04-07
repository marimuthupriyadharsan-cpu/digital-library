CREATE DATABASE IF NOT EXISTS digital_library;
USE digital_library;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category ENUM('Fiction','Science','History','Technology','Literature','Philosophy') NOT NULL,
    year_published YEAR,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, category, year_published, description) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 1925, 'A novel about the American dream.'),
('A Brief History of Time', 'Stephen Hawking', 'Science', 1988, 'Cosmology for the general reader.'),
('Sapiens', 'Yuval Noah Harari', 'History', 2011, 'A history of humankind.'),
('Clean Code', 'Robert C. Martin', 'Technology', 2008, 'Handbook of agile software craftsmanship.'),
('1984', 'George Orwell', 'Fiction', 1949, 'A dystopian social science fiction novel.');
