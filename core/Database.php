<?php
/** Shared PDO connection for the application. */
class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            try {
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $error) {
                log_exception('Database connection failed', $error);
                throw new RuntimeException('Database connection is unavailable.');
            }
        }

        return self::$connection;
    }
}

// Kept as a small compatibility helper for existing Models and shared code.
function get_db_connection(): PDO
{
    return Database::getConnection();
}
