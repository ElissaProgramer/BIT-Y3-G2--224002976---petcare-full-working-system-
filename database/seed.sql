
-- PetCare Database Seed Data
USE petcare_db;
INSERT INTO users
(username, email, password_hash, role, is_active)
VALUES
('john_owner', 'john@example.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'owner', 1),

('mary_owner', 'mary@example.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'owner', 1),

('peter_staff', 'peter@example.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'staff', 1),

('admin', 'admin@example.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin', 1);


-- 2. Insert sample owners

INSERT INTO owners
(user_id, full_name, phone, email)
VALUES
(1, 'John Doe', '0788123456', 'john@example.com'),
(2, 'Mary Smith', '0788234567', 'mary@example.com');


-- 3. Insert sample pets

INSERT INTO pets
(owner_id, name, species, breed, dob)
VALUES
(1, 'Max', 'Dog', 'German Shepherd', '2021-05-10'),
(1, 'Bella', 'Cat', 'Persian', '2022-08-15'),
(2, 'Charlie', 'Dog', 'Labrador', '2020-03-20'),
(2, 'Luna', 'Cat', 'Siamese', '2023-01-12');


-- 4. Insert sample appointments

INSERT INTO appointments
(pet_id, service_type, appointment_date, status, notes)
VALUES
(1, 'vet', '2026-12-05', 'pending',
 'Regular health check-up'),

(2, 'grooming', '2026-12-06', 'confirmed',
 'Bathing and fur trimming'),

(3, 'vet', '2026-12-07', 'completed',
 'Vaccination completed'),

(4, 'grooming', '2026-12-08', 'cancelled',
 'Appointment cancelled by owner'),

(1, 'grooming', '2026-12-10', 'pending',
 'Nail trimming and bathing');

