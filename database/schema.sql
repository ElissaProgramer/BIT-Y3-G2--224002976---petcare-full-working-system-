
-- PetCare Database Schema

CREATE DATABASE IF NOT EXISTS petcare_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE petcare_db;


-- 1. USERS TABLE

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('owner', 'staff', 'admin') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_users PRIMARY KEY (user_id),
    CONSTRAINT uq_users_username UNIQUE (username),
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;


-- 2. OWNERS TABLE

CREATE TABLE IF NOT EXISTS owners (
    owner_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_owners PRIMARY KEY (owner_id),
    CONSTRAINT uq_owners_user_id UNIQUE (user_id),
    CONSTRAINT uq_owners_email UNIQUE (email),

    CONSTRAINT fk_owners_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- 3. PETS TABLE

CREATE TABLE IF NOT EXISTS pets (
    pet_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_id INT UNSIGNED NOT NULL,
    name VARCHAR(50) NOT NULL,
    species VARCHAR(50) NOT NULL,
    breed VARCHAR(50) NOT NULL,
    dob DATE NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_pets PRIMARY KEY (pet_id),
    INDEX idx_pets_owner_id (owner_id),

    CONSTRAINT fk_pets_owner
        FOREIGN KEY (owner_id) REFERENCES owners (owner_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;


-- 4. APPOINTMENTS TABLE

CREATE TABLE IF NOT EXISTS appointments (
    appointment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pet_id INT UNSIGNED NOT NULL,
    service_type ENUM('vet', 'grooming') NOT NULL,
    appointment_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled')
        NOT NULL DEFAULT 'pending',
    notes TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_appointments PRIMARY KEY (appointment_id),
    INDEX idx_appointments_pet_id (pet_id),

    CONSTRAINT fk_appointments_pet
        FOREIGN KEY (pet_id) REFERENCES pets (pet_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;


-- 5. UPDATE EXISTING USERS TABLE
-- Add is_active only if it does not already exist.

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS is_active TINYINT(1)
    NOT NULL DEFAULT 1 AFTER role;


-- 6. UPDATE EXISTING APPOINTMENT STATUSES
-- Preserve legacy values while converting them to staff workflow statuses.

ALTER TABLE appointments
    MODIFY status ENUM(
        'pending',
        'active',
        'closed',
        'confirmed',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending';

UPDATE appointments
SET status = 'confirmed'
WHERE status = 'active';

UPDATE appointments
SET status = 'completed'
WHERE status = 'closed';

ALTER TABLE appointments
    MODIFY status ENUM(
        'pending',
        'confirmed',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending';


-- END OF PETCARE DATABASE SCHEMA
