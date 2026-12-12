
USE restaurent;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS menu_items, reservations, `tables`, restaurants, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('customer','staff') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE restaurants (
  restaurant_id INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  location      VARCHAR(150) NOT NULL,
  phone         VARCHAR(20)  NOT NULL
) ENGINE=InnoDB;

CREATE TABLE `tables` (
  table_id      INT AUTO_INCREMENT PRIMARY KEY,
  restaurant_id INT NOT NULL,
  table_number  SMALLINT NOT NULL,
  capacity      TINYINT  NOT NULL CHECK (capacity BETWEEN 1 AND 20),
  status        ENUM('available','unavailable') NOT NULL DEFAULT 'available',
  UNIQUE KEY uq_restaurant_table (restaurant_id, table_number),
  CONSTRAINT fk_tables_restaurant FOREIGN KEY (restaurant_id)
    REFERENCES restaurants(restaurant_id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE reservations (
  reservation_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id          INT NULL,
  table_id         INT NOT NULL,
  customer_name    VARCHAR(80) NOT NULL,
  customer_phone   VARCHAR(20) NOT NULL,
  reservation_time DATETIME NOT NULL,
  party_size       TINYINT NOT NULL CHECK (party_size BETWEEN 1 AND 20),
  status           ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  INDEX idx_res_time (table_id, reservation_time),
  CONSTRAINT fk_res_table FOREIGN KEY (table_id) REFERENCES `tables`(table_id) ON DELETE CASCADE,
  CONSTRAINT fk_res_user  FOREIGN KEY (user_id)  REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE menu_items (
  item_id     INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(80)  NOT NULL,
  description VARCHAR(200) NOT NULL,
  price       INT NOT NULL CHECK (price >= 0),          -- Rwandan francs
  category    ENUM('Starters','Mains','Desserts','Drinks') NOT NULL,
  image       VARCHAR(60) NOT NULL DEFAULT 'dinner-table.jpg',
  popular     TINYINT(1) NOT NULL DEFAULT 0,
  available   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;
