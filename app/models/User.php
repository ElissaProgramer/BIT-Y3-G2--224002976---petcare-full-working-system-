<?php
/** User account persistence. */
class User
{
    public static function findActiveByEmail(string $email): ?array
    {
        $stmt = get_db_connection()->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        return $stmt->fetch() ?: null;
    }

    public static function findPasswordHash(int $userId): ?string
    {
        $stmt = get_db_connection()->prepare("SELECT password_hash FROM users WHERE user_id = ? AND role = 'owner' AND is_active = 1 LIMIT 1");
        $stmt->execute([$userId]);
        $hash = $stmt->fetchColumn();
        return is_string($hash) ? $hash : null;
    }

    public static function updatePasswordHash(int $userId, string $passwordHash): bool
    {
        $stmt = get_db_connection()->prepare("UPDATE users SET password_hash = ? WHERE user_id = ? AND role = 'owner' AND is_active = 1");
        $stmt->execute([$passwordHash, $userId]);
        return $stmt->rowCount() === 1;
    }

    public static function isActive(int $userId): bool
    {
        $stmt = get_db_connection()->prepare('SELECT is_active FROM users WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn() === 1;
    }

    public static function findAllWithOwners(): array
    {
        return get_db_connection()->query("SELECT u.user_id, u.username, u.email, u.role, u.is_active, u.created_at,
            o.full_name AS owner_name, o.phone AS owner_phone
            FROM users u LEFT JOIN owners o ON o.user_id = u.user_id
            ORDER BY FIELD(u.role, 'admin', 'staff', 'owner'), u.username ASC")->fetchAll();
    }

    public static function countActiveAdmins(): int
    {
        return (int) get_db_connection()->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1")->fetchColumn();
    }

    public static function countAll(): int
    {
        return (int) get_db_connection()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public static function setActive(int $userId, bool $active): int
    {
        $pdo = get_db_connection();
        if ($active) {
            $stmt = $pdo->prepare('UPDATE users SET is_active = 1 WHERE user_id = ? AND is_active = 0');
        } else {
            $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE user_id = ? AND is_active = 1
                AND (role <> 'admin' OR (SELECT admin_count FROM
                (SELECT COUNT(*) AS admin_count FROM users WHERE role = 'admin' AND is_active = 1) AS active_admins) > 1)");
        }
        $stmt->execute([$userId]);
        return $stmt->rowCount();
    }

    public static function findDuplicate(string $username, string $email): ?array
    {
        $stmt = get_db_connection()->prepare('SELECT username, email FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, strtolower($email)]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $username, string $email, string $passwordHash, string $role): void
    {
        $stmt = get_db_connection()->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)');
        $stmt->execute(['username' => $username, 'email' => strtolower($email), 'password_hash' => $passwordHash, 'role' => $role]);
    }
}
