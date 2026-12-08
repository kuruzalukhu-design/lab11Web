<?php
/**
 * Class Auth - autentikasi dan manajemen session Praktikum 11.
 * Menggunakan koneksi PDO $pdo dari config/database.php.
 */
class Auth
{
    private static function db(): PDO
    {
        global $pdo;
        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Koneksi database belum tersedia.');
        }
        return $pdo;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user'])
            && isset($_SESSION['user']['id']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash_set('error', 'Silakan login terlebih dahulu.');
            redirect(url('login'));
        }
    }

    public static function hasRole(string $role): bool
    {
        return self::check() && (($_SESSION['user']['role'] ?? 'user') === $role);
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki hak akses untuk halaman ini.');
        }
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT id, nama, email, password, role FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public static function register(string $nama, string $email, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = self::db()->prepare(
            "INSERT INTO users (nama, email, password, role)
             VALUES (:nama, :email, :password, 'user')"
        );
        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':password' => $hash,
        ]);
    }

    public static function login(string $email, string $password): bool
    {
        $user = self::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'] ?? 'user',
        ];
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }
}
