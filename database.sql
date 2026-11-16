CREATE DATABASE IF NOT EXISTS gvhss_library_db;
USE gvhss_library_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO users (username, password) VALUES 
('student', 'books123'),
('admin', 'gvhss2026');

CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO notices (title, description) VALUES 
('Plus One VHSE & HSS Admission 2026-27', 'Admission verification for Plus One Higher Secondary and Vocational Higher Secondary courses at GVHSS Mancha, Nedumangad begins Monday at 10:00 AM.'),
('School Library Digital Catalog Live', 'Students and teachers can now sign in via the View Books link to check real-time book availability.');

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    status VARCHAR(50) DEFAULT 'Available'
);

INSERT INTO books (book_title, author, category, status) VALUES 
('NCERT Physics Part 1 - Class XII', 'NCERT', 'Higher Secondary Science', 'Available'),
('Python Programming for Beginners', 'Dr. R. Nageswara Rao', 'VHSE Computer Science', 'Available'),
('Aadujeevitham (The Goat Days)', 'Benyamin', 'Malayalam Literature', 'Issued'),
('Randamoozham', 'M. T. Vasudevan Nair', 'Malayalam Literature', 'Available'),
('Principles of Accounting - Class XI', 'T. S. Grewal', 'Commerce', 'Available'),
('Database Management Systems', 'Raghu Ramakrishnan', 'VHSE IT & Computer', 'Available');
