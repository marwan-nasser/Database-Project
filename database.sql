CREATE DATABASE IF NOT EXISTS car_rental;
USE car_rental;

CREATE TABLE offices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(150) NOT NULL,
    phone VARCHAR(30)
);

CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    office_id INT NOT NULL,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    plate_number VARCHAR(30) NOT NULL UNIQUE,
    status ENUM('Active', 'Rented', 'Out of Service') NOT NULL DEFAULT 'Active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (office_id) REFERENCES offices(id)
);

CREATE TABLE car_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    status ENUM('Active', 'Rented', 'Out of Service') NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

-- Simple sample data
INSERT INTO offices (name, location, phone) VALUES
('Alexandria Office', 'Alexandria', '01000000001'),
('Cairo Office', 'Cairo', '01000000002');

INSERT INTO cars (office_id, model, year, plate_number, status) VALUES
(1, 'Toyota Corolla', 2022, 'ABC-123', 'Active'),
(2, 'Hyundai Elantra', 2021, 'XYZ-456', 'Rented');

INSERT INTO car_status_history (car_id, status) VALUES
(1, 'Active'),
(2, 'Rented');
