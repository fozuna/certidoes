<?php

class PasswordReset extends Model
{
    public function create(string $email): string
    {
        $token = bin2hex(random_bytes(24));
        $stmt = $this->db->prepare('INSERT INTO password_resets (email, token, expires_at, created_at) VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL 60 MINUTE), NOW())');
        $stmt->execute([
            'email' => trim($email),
            'token' => $token,
        ]);
        return $token;
    }

    public function findValid(string $token): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM password_resets WHERE token = :token AND used_at IS NULL AND expires_at >= NOW() ORDER BY id DESC LIMIT 1');
        $stmt->execute(['token' => $token]);
        return $stmt->fetch() ?: null;
    }

    public function consume(string $token): void
    {
        $stmt = $this->db->prepare('UPDATE password_resets SET used_at = NOW() WHERE token = :token');
        $stmt->execute(['token' => $token]);
    }
}
