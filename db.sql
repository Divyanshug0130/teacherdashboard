-- STEP 1 (only once the first time):
--   CREATE DATABASE internship_db;
-- STEP 2:
USE internship_db;

DROP TABLE IF EXISTS progress_reports;
DROP TABLE IF EXISTS guidelines;
DROP TABLE IF EXISTS evaluations;
DROP TABLE IF EXISTS internships;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS teachers;

CREATE TABLE teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emp_id VARCHAR(40) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120),
  password_hash CHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  department VARCHAR(100),
  batch VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE internships (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  company VARCHAR(150) NOT NULL,
  title VARCHAR(150) NOT NULL,
  start_date DATE,
  end_date DATE,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE evaluations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  internship_id INT NOT NULL UNIQUE,
  score_technical INT DEFAULT 0,
  score_report INT DEFAULT 0,
  score_punctuality INT DEFAULT 0,
  remarks TEXT,
  evaluated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
);

CREATE TABLE guidelines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE progress_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  internship_id INT NOT NULL,
  week_no INT NOT NULL,
  report_text TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
);

-- Demo teacher login:
--  Employee ID: T001
--  Password   : teacher123
INSERT INTO teachers (emp_id, name, email, password_hash)
VALUES ('T001','Demo Teacher','teacher@example.com', UPPER(SHA2('teacher123',256)));
