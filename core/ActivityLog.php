<?php
/** Append-only, line-delimited JSON audit trail stored outside the web root. */
final class ActivityLog
{
    public static function record(string $action, string $detail = ''): void
    {
        $user = function_exists('current_user') ? current_user() : null;
        $entry = [
            'timestamp' => date(DATE_ATOM),
            'user_id' => $user ? (int) $user['user_id'] : null,
            'user_name' => $user ? (string) $user['name'] : 'Guest',
            'role' => $user ? (string) $user['role'] : 'guest',
            'action' => $action,
            'detail' => $detail,
            'ip' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
        ];
        $json = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json === false || file_put_contents(ACTIVITY_LOG_FILE, $json . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            error_log('Unable to write the activity audit log in ' . __FILE__ . ':' . __LINE__);
        }
    }

    /** @return list<array<string, mixed>> */
    public static function recent(int $limit = 200): array
    {
        if (!is_file(ACTIVITY_LOG_FILE) || !is_readable(ACTIVITY_LOG_FILE)) return [];
        $lines = file(ACTIVITY_LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) return [];
        $entries = [];
        foreach (array_slice(array_reverse($lines), 0, max(1, min($limit, 1000))) as $line) {
            $entry = json_decode($line, true);
            if (is_array($entry)) $entries[] = $entry;
        }
        return $entries;
    }
}
