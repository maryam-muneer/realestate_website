-- Database: seven8six_db
CREATE DATABASE IF NOT EXISTS seven8six_db;
USE seven8six_db;

-- USERS TABLE
CREATE TABLE users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
);

-- CONTACTS TABLE
CREATE TABLE contacts (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

-- Default Admin 
INSERT INTO users (username, email, password)
VALUES ('admin', 'admin@gmail.com', '1234');