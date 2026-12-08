<?php
/**
 * PetCare — Pet Model
 */

class Pet {
    
    /**
     * Get all pets for a specific owner.
     */
    public static function findByOwnerId(int $ownerId): array {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT * FROM pets WHERE owner_id = ? ORDER BY name ASC");
        $stmt->execute([$ownerId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Count how many pets an owner has.
     */
    public static function countByOwnerId(int $ownerId): int {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM pets WHERE owner_id = ?");
        $stmt->execute([$ownerId]);
        
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count ALL pets in the system (for Admin).
     */
    public static function countAll(): int {
        $pdo = get_db_connection();
        $stmt = $pdo->query("SELECT COUNT(*) FROM pets");
        return (int) $stmt->fetchColumn();
    }

    /** Pets with appointment history, visible to staff as a read-only care list. */
    public static function findForStaff(): array {
        $pdo = get_db_connection();
        $sql = "SELECT p.*, o.full_name AS owner_name, o.phone AS owner_phone,
                       o.email AS owner_email,
                       MAX(a.appointment_date) AS last_appointment,
                       SUM(CASE WHEN a.status IN ('pending', 'confirmed') AND a.appointment_date >= CURDATE() THEN 1 ELSE 0 END) AS upcoming_count
                FROM pets p
                JOIN owners o ON p.owner_id = o.owner_id
                JOIN appointments a ON a.pet_id = p.pet_id
                GROUP BY p.pet_id, o.full_name, o.phone, o.email
                ORDER BY p.name ASC";
        return $pdo->query($sql)->fetchAll();
    }

    public static function findAllWithOwners(): array {
        return get_db_connection()->query("SELECT p.*, o.full_name AS owner_name FROM pets p JOIN owners o ON p.owner_id = o.owner_id ORDER BY p.name ASC")->fetchAll();
    }

    public static function findOwned(int $petId, int $ownerId): ?array {
        $stmt = get_db_connection()->prepare('SELECT * FROM pets WHERE pet_id = ? AND owner_id = ? LIMIT 1');
        $stmt->execute([$petId, $ownerId]);
        return $stmt->fetch() ?: null;
    }

    public static function deleteOwned(int $petId, int $ownerId): int {
        $stmt = get_db_connection()->prepare('DELETE FROM pets WHERE pet_id = :pet_id AND owner_id = :owner_id');
        $stmt->execute(['pet_id' => $petId, 'owner_id' => $ownerId]);
        return $stmt->rowCount();
    }

    public static function saveOwned(int $ownerId, array $pet, ?int $petId = null): void {
        $pdo = get_db_connection();
        if ($petId !== null) {
            $stmt = $pdo->prepare('UPDATE pets SET name = :name, species = :species, breed = :breed, dob = :dob WHERE pet_id = :pet_id AND owner_id = :owner_id');
            $pet['pet_id'] = $petId;
            $pet['owner_id'] = $ownerId;
        } else {
            $stmt = $pdo->prepare('INSERT INTO pets (owner_id, name, species, breed, dob) VALUES (:owner_id, :name, :species, :breed, :dob)');
            $pet['owner_id'] = $ownerId;
        }
        $stmt->execute($pet);
    }
}
