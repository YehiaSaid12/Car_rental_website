CREATE DATABASE IF NOT EXISTS car_rental_fixed CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE car_rental_fixed;

CREATE TABLE office (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL
);

CREATE TABLE customer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
INSERT INTO staff(username,password) VALUES ('admin','$2y$12$Hgs5xHTqLt8CDzFleYArM.dr7kDsM/2igmpERYoQtSC8BRJT73Hoq');

CREATE TABLE car (
    id INT AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    plate VARCHAR(30) UNIQUE NOT NULL,
    office_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('Active','Out of service','Rented') DEFAULT 'Active',
    FOREIGN KEY(office_id) REFERENCES office(id)
);

CREATE TABLE reservation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    car_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    pickup_date DATE NULL,
    return_date DATE NULL,
    rate DECIMAL(10,2) NOT NULL,
    status ENUM('Reserved','Picked up','Completed') DEFAULT 'Reserved',
    FOREIGN KEY(customer_id) REFERENCES customer(id),
    FOREIGN KEY(car_id) REFERENCES car(id)
);

CREATE TABLE payment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT UNIQUE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    paid_on DATE NOT NULL,
    FOREIGN KEY(reservation_id) REFERENCES reservation(id)
);

CREATE TABLE car_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    status ENUM('Active','Out of service','Rented') NOT NULL,
    changed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(car_id) REFERENCES car(id)
);

INSERT INTO office(name)
VALUES
    ('Alexandria'),
    ('Cairo'),
    ('Giza');

INSERT INTO car(model,year,plate,office_id,price)
VALUES
    ('Toyota Corolla',2024,'ABC123',1,800),
    ('Hyundai Accent',2023,'DEF456',2,650),
    ('Kia Sportage',2025,'GHI789',3,1200),
    ('Nissan Sunny',2022,'JKL012',1,600),
    ('Honda Civic',2024,'MNO345',2,900),
    ('Renault Logan',2023,'PQR678',3,550),
    ('Mazda 3',2024,'STU901',1,850),
    ('Toyota Yaris',2023,'VWX234',2,620),
    ('Hyundai Tucson',2025,'YZA567',3,1100);

INSERT INTO car_history(car_id,status,changed_at) SELECT id,status,CURDATE()-INTERVAL 10 DAY FROM car;

-- Sample customers share the demo password demo12345.
INSERT INTO customer(name,email,phone,password) VALUES
    ('Demo Customer One','demo1@example.com','01000000001','$2y$12$N4Ms.j5/6u6Ycd6X25ryC.wN6fXO..vpRC2elCcMTzdYTYwdxFFGq'),
    ('Demo Customer Two','demo2@example.com','01000000002','$2y$12$N4Ms.j5/6u6Ycd6X25ryC.wN6fXO..vpRC2elCcMTzdYTYwdxFFGq');

INSERT INTO reservation(customer_id,car_id,start_date,end_date,pickup_date,return_date,rate,status) VALUES
    (1,1,CURDATE()-INTERVAL 5 DAY,CURDATE()-INTERVAL 3 DAY,CURDATE()-INTERVAL 5 DAY,CURDATE()-INTERVAL 3 DAY,800,'Completed'),
    (2,2,CURDATE()-INTERVAL 4 DAY,CURDATE()-INTERVAL 2 DAY,CURDATE()-INTERVAL 4 DAY,CURDATE()-INTERVAL 2 DAY,650,'Completed'),
    (1,3,CURDATE()+INTERVAL 2 DAY,CURDATE()+INTERVAL 4 DAY,NULL,NULL,1200,'Reserved'),
    (2,4,CURDATE()-INTERVAL 3 DAY,CURDATE()-INTERVAL 1 DAY,CURDATE()-INTERVAL 3 DAY,CURDATE()-INTERVAL 1 DAY,600,'Completed'),
    (1,5,CURDATE(),CURDATE()+INTERVAL 2 DAY,NULL,NULL,900,'Reserved');
INSERT INTO payment(reservation_id,amount,paid_on) VALUES
    (1,1600,CURDATE()-INTERVAL 3 DAY),
    (2,1300,CURDATE()-INTERVAL 2 DAY),
    (4,1200,CURDATE()-INTERVAL 1 DAY);
-- Seed historical status changes for the two completed rentals.
INSERT INTO car_history(car_id,status,changed_at) VALUES
    (1,'Active',CURDATE()-INTERVAL 6 DAY),
    (1,'Rented',CURDATE()-INTERVAL 5 DAY),
    (1,'Active',CURDATE()-INTERVAL 3 DAY),
    (2,'Active',CURDATE()-INTERVAL 5 DAY),
    (2,'Rented',CURDATE()-INTERVAL 4 DAY),
    (2,'Active',CURDATE()-INTERVAL 2 DAY),
    (4,'Rented',CURDATE()-INTERVAL 3 DAY),
    (4,'Active',CURDATE()-INTERVAL 1 DAY);
