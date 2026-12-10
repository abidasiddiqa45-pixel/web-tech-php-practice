CREATE DATABASE IF NOT EXISTS school;
USE school;

CREATE TABLE IF NOT EXISTS students (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100) NOT NULL,
    course VARCHAR(50)  NOT NULL
);

INSERT INTO students (name, course) VALUES
    ('Rahim Uddin', 'CSE'),
    ('Nadia Islam', 'CS');
