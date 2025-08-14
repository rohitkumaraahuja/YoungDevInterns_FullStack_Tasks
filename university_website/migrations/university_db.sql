-- Create database (create manually in phpMyAdmin as university_db)
-- Tables
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  credits INT DEFAULT 3,
  description TEXT,
  image_path VARCHAR(255),
  CONSTRAINT fk_courses_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS faculty (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  designation VARCHAR(120),
  email VARCHAR(150),
  bio TEXT,
  image_path VARCHAR(255),
  CONSTRAINT fk_faculty_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed data
INSERT INTO admin (username, password_hash) VALUES
('admin', '$2b$10$7a8GCzzUVoL2MxoKONOI6eA8z2VrYLbx/CSA/G5nWY/YcADqtnS5u')
ON DUPLICATE KEY UPDATE username=VALUES(username);

INSERT INTO departments (name, description) VALUES
('Computer Science', 'Programming, AI, data structures, and systems.'),
('Business Administration', 'Finance, marketing, management, and entrepreneurship.'),
('Electrical Engineering', 'Electronics, power systems, and communication.');

INSERT INTO courses (department_id, title, credits, description) VALUES
(1, 'Introduction to Programming', 3, 'Learn programming fundamentals with practical projects.'),
(1, 'Data Structures & Algorithms', 4, 'Efficient problem solving and algorithmic thinking.'),
(2, 'Principles of Marketing', 3, 'Core marketing concepts and strategies.'),
(3, 'Circuit Analysis', 4, 'Foundations of electrical circuits and systems.');

INSERT INTO faculty (department_id, name, designation, email, bio) VALUES
(1, 'Dr. Ayesha Khan', 'Professor', 'ayesha.khan@questor.edu', 'Researcher in AI and Machine Learning.'),
(2, 'Mr. Bilal Ahmed', 'Lecturer', 'bilal.ahmed@questor.edu', 'Focus on digital marketing and brand strategy.'),
(3, 'Engr. Sara Ali', 'Assistant Professor', 'sara.ali@questor.edu', 'Specialist in power systems.');
