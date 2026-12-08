<?php
/**
 * PetCare — Owner Model
 */

class Owner {

    public static function createAccount(string $fullName, string $phone, string $email, string $temporaryHash): void
    {
        $pdo = get_db_connection();
        $normalizedEmail = strtolower($email);
        $stmt = $pdo->prepare('SELECT user_id, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$normalizedEmail]);
        $ownerUser = $stmt->fetch();
        if ($ownerUser && $ownerUser['role'] !== 'owner') throw new DomainException('non-owner');
        if ($ownerUser) {
            $stmt = $pdo->prepare('SELECT owner_id FROM owners WHERE user_id = ? OR email = ? LIMIT 1');
            $stmt->execute([$ownerUser['user_id'], $normalizedEmail]);
            if ($stmt->fetch()) throw new DomainException('existing-owner');
        }

        $pdo->beginTransaction();
        try {
            if (!$ownerUser) {
                $localPart = strstr($normalizedEmail, '@', true);
                $username = preg_replace('/[^a-z0-9_]/', '_', $localPart ?: 'owner');
                $username = substr($username, 0, 35) . '_' . bin2hex(random_bytes(3));
                if (strlen($username) < 3) $username = 'owner_' . $username;
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, 'owner')");
                $stmt->execute(['username' => $username, 'email' => $normalizedEmail, 'password_hash' => $temporaryHash]);
                $userId = $pdo->lastInsertId();
            } else {
                $stmt = $pdo->prepare("UPDATE users SET password_hash = :password_hash WHERE user_id = :user_id AND role = 'owner'");
                $stmt->execute(['password_hash' => $temporaryHash, 'user_id' => $ownerUser['user_id']]);
                $userId = $ownerUser['user_id'];
            }
            $stmt = $pdo->prepare('INSERT INTO owners (user_id, full_name, phone, email) VALUES (:user_id, :full_name, :phone, :email)');
            $stmt->execute(['user_id' => $userId, 'full_name' => $fullName, 'phone' => $phone, 'email' => $normalizedEmail]);
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }
    
    /**
     * Find an owner profile by the user_id (from session).
     */
    public static function findByUserId(int $userId): ?array {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT * FROM owners WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $owner = $stmt->fetch();
        
        return $owner ?: null;
    }

    public static function updateProfile(int $userId, string $fullName, string $phone, string $email): void
    {
        $pdo = get_db_connection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE owners SET full_name = ?, phone = ?, email = ? WHERE user_id = ?');
            $stmt->execute([$fullName, $phone, $email, $userId]);
            if ($stmt->rowCount() === 0) {
                $check = $pdo->prepare('SELECT owner_id FROM owners WHERE user_id = ? LIMIT 1');
                $check->execute([$userId]);
                if (!$check->fetchColumn()) throw new RuntimeException('Owner profile not found.');
            }

            $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE user_id = ? AND role = 'owner'");
            $stmt->execute([$email, $userId]);
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }
}
