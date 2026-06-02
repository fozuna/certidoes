<?php

class Company extends Model
{
    public function all(array $filters = []): array
    {
        $sql = 'SELECT c.id, c.legal_name, c.trade_name, c.cnpj, c.responsible_name, c.email, c.phone, c.status, c.created_at, c.updated_at,
                COUNT(cert.id) AS certificates_count,
                SUM(CASE WHEN cert.status = "Vencida" THEN 1 ELSE 0 END) AS expired_count,
                SUM(CASE WHEN cert.status = "Proxima do vencimento" THEN 1 ELSE 0 END) AS warning_count
                FROM companies c
                LEFT JOIN certificates cert ON cert.company_id = c.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (c.legal_name LIKE :search OR c.trade_name LIKE :search OR c.cnpj LIKE :search)';
            $params['search'] = '%' . trim((string) $filters['search']) . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND c.status = :status';
            $params['status'] = trim((string) $filters['status']);
        }

        $sql .= ' GROUP BY c.id, c.legal_name, c.trade_name, c.cnpj, c.responsible_name, c.email, c.phone, c.status, c.created_at, c.updated_at
                  ORDER BY c.legal_name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function activeAll(): array
    {
        $stmt = $this->db->prepare('SELECT id, legal_name, trade_name FROM companies WHERE status = :status ORDER BY legal_name ASC');
        $stmt->execute(['status' => 'Ativa']);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM companies WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function cnpjExists(string $cnpj, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM companies WHERE cnpj = :cnpj';
        $params = ['cnpj' => only_numbers($cnpj)];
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
        $stmt = $this->db->prepare('INSERT INTO companies (legal_name, trade_name, cnpj, responsible_name, email, phone, status, created_at, updated_at) VALUES (:legal_name, :trade_name, :cnpj, :responsible_name, :email, :phone, :status, NOW(), NOW())');
        $stmt->execute([
            'legal_name' => trim((string) $data['legal_name']),
            'trade_name' => trim((string) $data['trade_name']),
            'cnpj' => only_numbers((string) $data['cnpj']),
            'responsible_name' => trim((string) $data['responsible_name']),
            'email' => trim((string) $data['email']),
            'phone' => trim((string) $data['phone']),
            'status' => trim((string) $data['status']),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateRecord(int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE companies SET legal_name = :legal_name, trade_name = :trade_name, cnpj = :cnpj, responsible_name = :responsible_name, email = :email, phone = :phone, status = :status, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'legal_name' => trim((string) $data['legal_name']),
            'trade_name' => trim((string) $data['trade_name']),
            'cnpj' => only_numbers((string) $data['cnpj']),
            'responsible_name' => trim((string) $data['responsible_name']),
            'email' => trim((string) $data['email']),
            'phone' => trim((string) $data['phone']),
            'status' => trim((string) $data['status']),
        ]);
    }

    public function dependencySummary(int $id): array
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM certificates WHERE company_id = :id');
        $stmt->execute(['id' => $id]);

        return [
            'certidoes vinculadas' => (int) $stmt->fetchColumn(),
        ];
    }

    public function deleteRecord(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM companies WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
