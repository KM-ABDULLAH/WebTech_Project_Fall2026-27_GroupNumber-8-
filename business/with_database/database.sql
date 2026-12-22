-- Run this in phpMyAdmin (SQL tab) to create the ParcelPaiso database
CREATE DATABASE IF NOT EXISTS parcelpaiso CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE parcelpaiso;

-- One row per business account (filled by the signup form)
CREATE TABLE IF NOT EXISTS businesses (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    business_name VARCHAR(100) NOT NULL,
    business_type VARCHAR(50)  NOT NULL,
    city          VARCHAR(60)  NOT NULL,
    address       VARCHAR(255) NOT NULL,
    full_name     VARCHAR(100) NOT NULL,
    phone         VARCHAR(11)  NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- One row per delivery request (for the dashboard, next step)
CREATE TABLE IF NOT EXISTS orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    order_code     VARCHAR(20)  NOT NULL UNIQUE,
    business_id    INT          NOT NULL,
    receiver_name  VARCHAR(100) NOT NULL,
    receiver_phone VARCHAR(11)  NOT NULL,
    address        VARCHAR(255) NOT NULL,
    item           VARCHAR(150) NOT NULL,
    weight_kg      INT          NOT NULL DEFAULT 1,
    price          INT          NOT NULL,
    status         ENUM('Pending','Picked up','On the way','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);
