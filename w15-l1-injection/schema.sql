USE wstlab;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  course VARCHAR(40) NOT NULL
);

INSERT INTO students (name, course) VALUES
('Student One', 'BSIT'),
('Student Two', 'BSCS'),
('Student Three', 'BSIS'),
('Student Four', 'BSIT');

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL,
  category VARCHAR(20) NOT NULL,
  body VARCHAR(200) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
