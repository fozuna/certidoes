<?php

class CertificateType extends Model
{
    public function all(array $filters = []): array
    {
        $sql = 'SELECT ct.id, ct.name, ct.issuing_body, ct.description, ct.periodicity_days, ct.alert_days, ct.is_required, ct.is_active, ct.created_at, ct.updated_at,
                COUNT(c.id) AS certificates_count
                FROM certificate_types ct
                LEFT JOIN certificates c ON c.certificate_type_id = ct.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (ct.name LIKE :search OR ct.issuing_body LIKE :search)';
            $params['search'] = '%' . trim((string) $filters['search']) . '%';
        }

        if (($filters['is_active'] ?? '') !== '') {
            $sql .= ' AND ct.is_active = :is_active';
            $params['is_active'] = (int) $filters['is_active'];
        }

        $sql .= ' GROUP BY ct.id, ct.name, ct.issuing_body, ct.description, ct.periodicity_days, ct.alert_days, ct.is_required, ct.is_active, ct.created_at, ct.updated_at
                  ORDER BY ct.name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function activeAll(): array
    {
        $stmt = $this->db->prepare('SELECT id, name, issuing_body, alert_days FROM certificate_types WHERE is_active = 1 ORDER BY name ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM certificate_types WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO certificate_types (name, issuing_body, description, periodicity_days, alert_days, is_required, is_active, created_at, updated_at) VALUES (:name, :issuing_body, :description, :periodicity_days, :alert_days, :is_required, :is_active, NOW(), NOW())');
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'issuing_body' => trim((string) $data['issuing_body']),
            'description' => trim((string) $data['description']),
            'periodicity_days' => $data['periodicity_days'] !== '' ? (int) $data['periodicity_days'] : null,
            'alert_days' => (int) ($data['alert_days'] ?: Config::get('DEFAULT_ALERT_DAYS', 15)),
            'is_required' => (int) ($data['is_required'] ?? 1),
            'is_active' => (int) ($data['is_active'] ?? 1),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateRecord(int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE certificate_types SET name = :name, issuing_body = :issuing_body, description = :description, periodicity_days = :periodicity_days, alert_days = :alert_days, is_required = :is_required, is_active = :is_active, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'name' => trim((string) $data['name']),
            'issuing_body' => trim((string) $data['issuing_body']),
            'description' => trim((string) $data['description']),
            'periodicity_days' => $data['periodicity_days'] !== '' ? (int) $data['periodicity_days'] : null,
            'alert_days' => (int) ($data['alert_days'] ?: Config::get('DEFAULT_ALERT_DAYS', 15)),
            'is_required' => (int) ($data['is_required'] ?? 1),
            'is_active' => (int) ($data['is_active'] ?? 1),
        ]);
    }

    public function dependencySummary(int $id): array
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM certificates WHERE certificate_type_id = :id');
        $stmt->execute(['id' => $id]);

        return [
            'certidoes vinculadas' => (int) $stmt->fetchColumn(),
        ];
    }

    public function deleteRecord(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM certificate_types WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
