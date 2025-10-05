-- Enhanced Database Schema for Faculty Feedback System

CREATE DATABASE IF NOT EXISTS faculty_feedback_db;
USE faculty_feedback_db;

-- Admin table
CREATE TABLE IF NOT EXISTS admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sections table
CREATE TABLE IF NOT EXISTS sections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_name VARCHAR(10) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Faculty table
CREATE TABLE IF NOT EXISTS faculty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    faculty_name VARCHAR(100) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    section_id INT NOT NULL,
    email VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES sections(id),
    UNIQUE KEY unique_faculty_section (faculty_name, section_id, subject)
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    section VARCHAR(10) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Feedback table
CREATE TABLE IF NOT EXISTS feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    faculty_name VARCHAR(100) NOT NULL,
    q1 INT NOT NULL CHECK (q1 BETWEEN 1 AND 5),
    q2 INT NOT NULL CHECK (q2 BETWEEN 1 AND 5),
    q3 INT NOT NULL CHECK (q3 BETWEEN 1 AND 5),
    q4 INT NOT NULL CHECK (q4 BETWEEN 1 AND 5),
    q5 INT NOT NULL CHECK (q5 BETWEEN 1 AND 5),
    section VARCHAR(10) NOT NULL,
    comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    UNIQUE KEY unique_feedback (student_id, faculty_name)
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert some default sections
INSERT INTO sections (section_name) VALUES 
('A'), ('B'), ('C'), ('D');

-- Feedback categories for future enhancements
CREATE TABLE IF NOT EXISTS feedback_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE
);

-- Insert default categories
INSERT INTO feedback_categories (category_name, description) VALUES 
('Teaching Skills', 'Evaluation of teaching methodology and clarity'),
('Subject Knowledge', 'Assessment of faculty expertise in subject'),
('Communication', 'Effectiveness in student interaction'),
('Discipline', 'Punctuality and classroom management'),
('Overall', 'General satisfaction with faculty');