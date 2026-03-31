USE campus_event_management;

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) UNIQUE,
    full_name VARCHAR(100),
    email VARCHAR(100),
    department VARCHAR(50),
    year_of_study INT
);

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(150),
    max_capacity INT,
    status VARCHAR(20)
);

CREATE TABLE registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    event_id INT
);