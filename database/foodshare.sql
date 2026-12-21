CREATE DATABASE IF NOT EXISTS foodshare
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE foodshare;

-- 1. ROLES
CREATE TABLE IF NOT EXISTS roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

-- 2. USERS
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_roles
        FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

-- 3. FOOD CATEGORIES
CREATE TABLE IF NOT EXISTS food_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- 4. FOOD DONATIONS
CREATE TABLE IF NOT EXISTS food_donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    food_name VARCHAR(150) NOT NULL,
    quantity VARCHAR(100) NOT NULL,
    expiry_date DATE NOT NULL,
    description TEXT,
    status ENUM(
        'Pending',
        'Approved',
        'Rejected',
        'Collected',
        'Completed'
    ) NOT NULL DEFAULT 'Pending',
    receipt_no VARCHAR(50) UNIQUE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_donations_users
        FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_donations_categories
        FOREIGN KEY (category_id) REFERENCES food_categories(category_id)
);

-- 5. REQUEST STATUSES
CREATE TABLE IF NOT EXISTS request_statuses (
    requested_status_id INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) NOT NULL UNIQUE
);

-- 6. FOOD REQUESTS
CREATE TABLE IF NOT EXISTS food_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_name VARCHAR(150) NOT NULL,
    quantity VARCHAR(100) NOT NULL,
    request_date DATE NOT NULL,
    delivery_address TEXT NOT NULL,
    reason TEXT,
    request_status_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_requests_users
        FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_requests_statuses
        FOREIGN KEY (request_status_id)
        REFERENCES request_statuses(requested_status_id)
);

-- 7. DONATION SCHEDULES
CREATE TABLE IF NOT EXISTS donation_schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    donation_id INT NOT NULL,
    pickup_date DATE NOT NULL,
    pickup_time TIME NOT NULL,
    pickup_location TEXT NOT NULL,
    status ENUM(
        'Scheduled',
        'Rescheduled',
        'Completed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_schedules_donations
        FOREIGN KEY (donation_id)
        REFERENCES food_donations(donation_id)
        ON DELETE CASCADE
);

-- INITIAL DATA: ROLES
INSERT IGNORE INTO roles (role_name) VALUES
('donor'),
('recipient'),
('staff'),
('admin'),
('administrator');

-- INITIAL DATA: FOOD CATEGORIES
INSERT IGNORE INTO food_categories
(category_name, description) VALUES
('Dry Food', 'Rice, flour, sugar and noodles'),
('Canned Food', 'Canned sardines, tuna and beans'),
('Fresh Food', 'Vegetables and fruits'),
('Beverages', 'Milk, juice and drinking water'),
('Others', 'Other food donations');

-- INITIAL DATA: REQUEST STATUSES
INSERT IGNORE INTO request_statuses (status_name) VALUES
('Pending'),
('Approved'),
('Rejected'),
('Completed'),
('Fulfilled');

