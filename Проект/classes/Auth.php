<?php

class Auth
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register(array $data): int|false
    {
        $exists = $this->db->getOne('users', 'login = :login', [
            'login' => $data['login']
        ]);

        if ($exists) {
            return false;
        }

        return $this->db->create('users', [
            'role' => 'user',
            'full_name' => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'login' => $data['login'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }

    public function login(string $login, string $password): bool
    {
        $user = $this->db->getOne('users', 'login = :login', ['login' => $login]);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'role' => $user['role'],
            'full_name' => $user['full_name'],
            'login' => $user['login']
        ];

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public function isAdmin(): bool
    {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }
}
