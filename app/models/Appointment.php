<?php
/**
 * PetCare — Appointment Model
 */

class Appointment {
    
    /**
     * Get upcoming appointments for a specific owner.
     * Joins appointments with pets to ensure we only get this owner's data.
     */
    public static function findUpcomingByOwner(int $ownerId): array {
        $pdo = get_db_connection();
        
        $sql = "SELECT a.*, p.name AS pet_name 
                FROM appointments a
                JOIN pets p ON a.pet_id = p.pet_id
                WHERE p.owner_id = ? 
                AND a.appointment_date >= CURDATE()
                AND a.status IN ('pending', 'confirmed')
                ORDER BY a.appointment_date ASC";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ownerId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Count appointments by status for a specific owner.
     */
    public static function countByStatus(int $ownerId, string $status): int {
        $pdo = get_db_connection();
        
        $sql = "SELECT COUNT(*) 
                FROM appointments a
                JOIN pets p ON a.pet_id = p.pet_id
                WHERE p.owner_id = ? AND a.status = ?";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ownerId, $status]);
        
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count ALL appointments by status (for Admin).
     */
    public static function countAllByStatus(string $status): int {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE status = ?");
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count today's appointments (for Staff).
     */
    public static function countToday(): int {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /** Appointments with pet and owner details for staff workflows. */
    public static function findAllForStaff(): array {
        $pdo = get_db_connection();
        $sql = "SELECT a.*, p.name AS pet_name, p.species, p.breed,
                       o.full_name AS owner_name, o.phone AS owner_phone
                FROM appointments a
                JOIN pets p ON a.pet_id = p.pet_id
                JOIN owners o ON p.owner_id = o.owner_id
                ORDER BY CASE a.status WHEN 'pending' THEN 0 WHEN 'confirmed' THEN 1 ELSE 2 END,
                         a.appointment_date ASC, a.appointment_id DESC";
        return $pdo->query($sql)->fetchAll();
    }

    public static function findTodayForStaff(): array {
        $pdo = get_db_connection();
        $sql = "SELECT a.*, p.name AS pet_name, o.full_name AS owner_name
                FROM appointments a
                JOIN pets p ON a.pet_id = p.pet_id
                JOIN owners o ON p.owner_id = o.owner_id
                WHERE a.appointment_date = CURDATE()
                ORDER BY a.appointment_id ASC";
        return $pdo->query($sql)->fetchAll();
    }

    public static function findAllWithOwners(): array {
        return get_db_connection()->query("SELECT a.*, p.name AS pet_name, o.full_name AS owner_name FROM appointments a JOIN pets p ON a.pet_id = p.pet_id JOIN owners o ON p.owner_id = o.owner_id ORDER BY a.appointment_date DESC, a.appointment_id DESC")->fetchAll();
    }

    public static function findAllByOwner(int $ownerId): array {
        $stmt = get_db_connection()->prepare('SELECT a.*, p.name AS pet_name FROM appointments a JOIN pets p ON a.pet_id = p.pet_id WHERE p.owner_id = ? ORDER BY a.appointment_date DESC');
        $stmt->execute([$ownerId]);
        return $stmt->fetchAll();
    }

    public static function cancelOwned(int $appointmentId, int $ownerId): int {
        $stmt = get_db_connection()->prepare("UPDATE appointments a JOIN pets p ON a.pet_id = p.pet_id SET a.status = 'cancelled' WHERE a.appointment_id = ? AND p.owner_id = ? AND a.status IN ('pending', 'confirmed')");
        $stmt->execute([$appointmentId, $ownerId]);
        return $stmt->rowCount();
    }

    public static function petBelongsToOwner(int $petId, int $ownerId): bool {
        $stmt = get_db_connection()->prepare('SELECT pet_id FROM pets WHERE pet_id = ? AND owner_id = ?');
        $stmt->execute([$petId, $ownerId]);
        return (bool) $stmt->fetch();
    }

    public static function create(int $petId, string $service, string $date, string $notes): void {
        $stmt = get_db_connection()->prepare('INSERT INTO appointments (pet_id, service_type, appointment_date, status, notes) VALUES (:pet_id, :service_type, :appointment_date, :status, :notes)');
        $stmt->execute([':pet_id' => $petId, ':service_type' => $service, ':appointment_date' => $date, ':status' => 'pending', ':notes' => $notes]);
    }

    /** Check whether the project's date-level appointment slot is free. */
    public static function isDateAvailable(string $date): bool {
        $stmt = get_db_connection()->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status IN ('pending', 'confirmed')");
        $stmt->execute([$date]);
        return (int) $stmt->fetchColumn() === 0;
    }

    /** Serialize same-date bookings so simultaneous requests cannot both claim the slot. */
    public static function createIfDateAvailable(int $petId, string $service, string $date, string $notes): bool {
        $pdo = get_db_connection();
        $lockName = 'petcare_booking_' . str_replace('-', '', $date);
        $lock = $pdo->prepare('SELECT GET_LOCK(?, 5)');
        $lock->execute([$lockName]);
        if ((int) $lock->fetchColumn() !== 1) return false;
        try {
            if (self::isDateAvailable($date) === false) return false;
            self::create($petId, $service, $date, $notes);
            return true;
        } finally {
            $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
            $release->execute([$lockName]);
        }
    }

    public static function updateStatus(int $appointmentId, string $to, string|array $from): int {
        if (is_array($from)) {
            $stmt = get_db_connection()->prepare('UPDATE appointments SET status = ? WHERE appointment_id = ? AND status IN (?, ?)');
            $stmt->execute([$to, $appointmentId, ...$from]);
        } else {
            $stmt = get_db_connection()->prepare('UPDATE appointments SET status = ? WHERE appointment_id = ? AND status = ?');
            $stmt->execute([$to, $appointmentId, $from]);
        }
        return $stmt->rowCount();
    }
}
