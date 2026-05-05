-- Energy Tracker Database Setup for XAMPP/phpMyAdmin
-- Run this SQL in phpMyAdmin to create the database and tables

-- Create the database
CREATE DATABASE IF NOT EXISTS energy_tracker;
USE energy_tracker;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create energy_usage table
CREATE TABLE IF NOT EXISTS energy_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    appliance VARCHAR(100) NOT NULL,
    energy DECIMAL(10, 2) NOT NULL,
    duration DECIMAL(10, 2) DEFAULT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes for better performance
CREATE INDEX idx_energy_user_id ON energy_usage(user_id);
CREATE INDEX idx_energy_date ON energy_usage(date);
CREATE INDEX idx_users_email ON users(email);
