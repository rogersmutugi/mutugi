-- create database (run separately if needed)
CREATE DATABASE IF NOT EXISTS road_assist CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE road_assist;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(50),
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fuel_prices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product VARCHAR(100) NOT NULL,
  price_per_liter DECIMAL(10,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'KES',
  effective_from DATE NULL,
  fetched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS petrol_stations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  osm_id BIGINT NOT NULL UNIQUE,
  name VARCHAR(255),
  address TEXT,
  lat DECIMAL(10,7),
  lon DECIMAL(10,7),
  source VARCHAR(100) DEFAULT 'overpass',
  last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  price_super DECIMAL(10,2) NULL,
  price_diesel DECIMAL(10,2) NULL,
  price_kerosene DECIMAL(10,2) NULL
);

CREATE INDEX idx_lat_lon ON petrol_stations(lat, lon);
