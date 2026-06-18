CREATE DATABASE IF NOT EXISTS passazhiram;
USE passazhiram;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE,
    password VARCHAR(50),
    fio VARCHAR(100),
    birth_date DATE,
    phone VARCHAR(20),
    email VARCHAR(100)
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    transport VARCHAR(50),
    start_date DATE,
    payment VARCHAR(50),
    status VARCHAR(50) DEFAULT 'Новая',
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT,
    user_id INT,
    text TEXT,
    FOREIGN KEY (application_id) REFERENCES applications(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
