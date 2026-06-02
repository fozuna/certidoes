<?php

class User extends Model
{
    public function all(array $filters = []): array
    {
        $sql = 'SELECT
                u.id,
                u.name,
                u.email,
                u.role,
                u.is_active,
                u.last_login_at,
                u.created_at,
                (
                    (SELECT COUNT(*) FROM certificates c WHERE c.created_by = u.id OR c.updated_by = u.id) +
                    (SELECT COUNT(*) FROM certificate_history ch WHERE ch.user_id = u.id) +
                    (SELECT COUNT(*) FROM activity_logs al WHERE al.user_id = u.id)
                ) AS dependency_count
                FROM users u
                WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (u.name LIKE :search OR u.email LIKE :search)';
            $params['search'] = '%' . trim((string) $filters['search']) . '%';
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= ' AND u.is_active = :status';
            $params['status'] = (int) $filters['status'];
        }

        $sql .= ' ORDER BY u.name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, email, role, is_active FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findDetailed(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, email, role, is_active, last_login_at, created_at, updated_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => trim($email)]);
        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = :email';
        $params = ['email' => trim($email)];

        if ($ignoreId) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, role, is_active, created_at, updated_at) VALUES (:name, :email, :password, :role, :is_active, NOW(), NOW())');
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'email' => trim((string) $data['email']),
            'password' => password_hash((string) $data['password'], PASSWORD_BCRYPT),
            'role' => trim((string) $data['role']),
            'is_active' => (int) ($data['is_active'] ?? 1),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateRecord(int $id, array $data): void
    {
        $fields = 'name = :name, email = :email, role = :role, is_active = :is_active, updated_at = NOW()';
        $params = [
            'id' => $id,
            'name' => trim((string) $data['name']),
            'email' => trim((string) $data['email']),
            'role' => trim((string) $data['role']),
            'is_active' => (int) ($data['is_active'] ?? 1),
        ];

        if (!empty($data['password'])) {
            $fields .= ', password = :password';
            $params['password'] = password_hash((string) $data['password'], PASSWORD_BCRYPT);
        }

        $stmt = $this->db->prepare("UPDATE users SET {$fields} WHERE id = :id");
        $stmt->execute($params);
    }

    public function toggle(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET is_active = IF(is_active = 1, 0, 1), updated_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function updateProfile(int $id, string $name, string $email): void
    {
        $stmt = $this->db->prepare('UPDATE users SET name = :name, email = :email, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'name' => trim($name),
            'email' => trim($email),
        ]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'password' => password_hash($password, PASSWORD_BCRYPT),
        ]);
    }

    public function markLastLogin(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function dependencySummary(int $id): array
    {
        $summary = [];

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM certificates WHERE created_by = :created_id OR updated_by = :updated_id');
        $stmt->execute([
            'created_id' => $id,
            'updated_id' => $id,
        ]);
        $summary['certidoes criadas'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM certificate_history WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        $summary['historico de certidoes'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM activity_logs WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        $summary['logs de auditoria'] = (int) $stmt->fetchColumn();

        return $summary;
    }

    public function deleteRecord(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
