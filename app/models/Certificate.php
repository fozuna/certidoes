<?php

class Certificate extends Model
{
    public function all(array $filters = []): array
    {
        $sql = 'SELECT cert.*, comp.legal_name, comp.trade_name, comp.cnpj, ct.name AS certificate_type_name, ct.issuing_body, ct.alert_days,
                creator.name AS created_by_name
                FROM certificates cert
                INNER JOIN companies comp ON comp.id = cert.company_id
                INNER JOIN certificate_types ct ON ct.id = cert.certificate_type_id
                LEFT JOIN users creator ON creator.id = cert.created_by
                WHERE 1=1';
        $params = [];

        if (!empty($filters['company_id'])) {
            $sql .= ' AND cert.company_id = :company_id';
            $params['company_id'] = (int) $filters['company_id'];
        }

        if (!empty($filters['certificate_type_id'])) {
            $sql .= ' AND cert.certificate_type_id = :certificate_type_id';
            $params['certificate_type_id'] = (int) $filters['certificate_type_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND cert.status = :status';
            $params['status'] = trim((string) $filters['status']);
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (comp.legal_name LIKE :search OR comp.trade_name LIKE :search OR cert.number LIKE :search)';
            $params['search'] = '%' . trim((string) $filters['search']) . '%';
        }

        if (!empty($filters['period_start'])) {
            $sql .= ' AND cert.expiry_date >= :period_start';
            $params['period_start'] = $filters['period_start'];
        }

        if (!empty($filters['period_end'])) {
            $sql .= ' AND cert.expiry_date <= :period_end';
            $params['period_end'] = $filters['period_end'];
        }

        $sql .= ' ORDER BY cert.expiry_date ASC, comp.legal_name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT cert.*, comp.legal_name, comp.trade_name, comp.cnpj, ct.name AS certificate_type_name, ct.issuing_body, ct.alert_days
            FROM certificates cert
            INNER JOIN companies comp ON comp.id = cert.company_id
            INNER JOIN certificate_types ct ON ct.id = cert.certificate_type_id
            WHERE cert.id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function history(int $certificateId): array
    {
        $stmt = $this->db->prepare('SELECT ch.*, u.name AS user_name FROM certificate_history ch LEFT JOIN users u ON u.id = ch.user_id WHERE ch.certificate_id = :certificate_id ORDER BY ch.created_at DESC');
        $stmt->execute(['certificate_id' => $certificateId]);
        return $stmt->fetchAll();
    }

    public function deleteRecord(int $id): bool
    {
        $certificate = $this->find($id);
        if (!$certificate) {
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM certificates WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $deleted = $stmt->rowCount() > 0;

        if ($deleted && !empty($certificate['file_name'])) {
            $file = rtrim((string) Config::get('UPLOAD_DIR'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $certificate['file_name'];
            if (is_file($file)) {
                @unlink($file);
            }
        }

        return $deleted;
    }

    public function create(array $data): int
    {
        $type = (new CertificateType())->find((int) $data['certificate_type_id']);
        $status = $this->calculateStatus($data['expiry_date'] ?? null, (int) ($type['alert_days'] ?? Config::get('DEFAULT_ALERT_DAYS', 15)));

        $stmt = $this->db->prepare('INSERT INTO certificates (company_id, certificate_type_id, number, issue_date, expiry_date, status, responsible_name, notes, file_name, created_by, updated_by, created_at, updated_at)
            VALUES (:company_id, :certificate_type_id, :number, :issue_date, :expiry_date, :status, :responsible_name, :notes, :file_name, :created_by, :updated_by, NOW(), NOW())');
        $stmt->execute([
            'company_id' => (int) $data['company_id'],
            'certificate_type_id' => (int) $data['certificate_type_id'],
            'number' => trim((string) $data['number']),
            'issue_date' => $data['issue_date'] ?: null,
            'expiry_date' => $data['expiry_date'] ?: null,
            'status' => $status,
            'responsible_name' => trim((string) $data['responsible_name']),
            'notes' => trim((string) $data['notes']),
            'file_name' => $data['file_name'] ?: null,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        $id = (int) $this->db->lastInsertId();
        $this->markPreviousAsRenewed($id, (int) $data['company_id'], (int) $data['certificate_type_id'], $data['expiry_date'] ?: null);
        $this->addHistory($id, 'Criacao', 'Certidao cadastrada no sistema.');
        $this->refreshStatuses();
        return $id;
    }

    public function updateRecord(int $id, array $data): void
    {
        $type = (new CertificateType())->find((int) $data['certificate_type_id']);
        $status = $this->calculateStatus($data['expiry_date'] ?? null, (int) ($type['alert_days'] ?? Config::get('DEFAULT_ALERT_DAYS', 15)));

        $stmt = $this->db->prepare('UPDATE certificates SET company_id = :company_id, certificate_type_id = :certificate_type_id, number = :number, issue_date = :issue_date, expiry_date = :expiry_date, status = :status, responsible_name = :responsible_name, notes = :notes, file_name = COALESCE(:file_name, file_name), updated_by = :updated_by, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'company_id' => (int) $data['company_id'],
            'certificate_type_id' => (int) $data['certificate_type_id'],
            'number' => trim((string) $data['number']),
            'issue_date' => $data['issue_date'] ?: null,
            'expiry_date' => $data['expiry_date'] ?: null,
            'status' => $status,
            'responsible_name' => trim((string) $data['responsible_name']),
            'notes' => trim((string) $data['notes']),
            'file_name' => $data['file_name'] ?: null,
            'updated_by' => Auth::id(),
        ]);

        $this->markPreviousAsRenewed($id, (int) $data['company_id'], (int) $data['certificate_type_id'], $data['expiry_date'] ?: null);
        $this->addHistory($id, 'Atualizacao', 'Dados da certidao atualizados.');
        $this->refreshStatuses();
    }

    public function refreshStatuses(): void
    {
        $items = $this->db->query('SELECT cert.id, cert.expiry_date, cert.status, ct.alert_days FROM certificates cert INNER JOIN certificate_types ct ON ct.id = cert.certificate_type_id WHERE cert.status <> "Renovada"')->fetchAll();
        $stmt = $this->db->prepare('UPDATE certificates SET status = :status WHERE id = :id');

        foreach ($items as $item) {
            $status = $this->calculateStatus($item['expiry_date'], (int) $item['alert_days']);
            $stmt->execute([
                'status' => $status,
                'id' => $item['id'],
            ]);
        }
    }

    public function dashboardMetrics(): array
    {
        $this->refreshStatuses();
        $sql = 'SELECT
                SUM(CASE WHEN status = "Vigente" THEN 1 ELSE 0 END) AS vigente,
                SUM(CASE WHEN status = "Vencida" THEN 1 ELSE 0 END) AS vencida,
                SUM(CASE WHEN status = "Proxima do vencimento" THEN 1 ELSE 0 END) AS proxima,
                SUM(CASE WHEN status = "Pendente" THEN 1 ELSE 0 END) AS pendente,
                COUNT(*) AS total
                FROM certificates';
        return $this->db->query($sql)->fetch() ?: [];
    }

    public function expiringRanking(int $limit = 6): array
    {
        $stmt = $this->db->prepare('SELECT cert.id, comp.trade_name, comp.legal_name, ct.name AS certificate_type_name, cert.expiry_date, cert.status
            FROM certificates cert
            INNER JOIN companies comp ON comp.id = cert.company_id
            INNER JOIN certificate_types ct ON ct.id = cert.certificate_type_id
            WHERE cert.status IN ("Proxima do vencimento", "Vencida")
            ORDER BY cert.expiry_date ASC
            LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function byMonth(): array
    {
        $sql = 'SELECT DATE_FORMAT(month_ref, "%m/%Y") AS label, total
            FROM (
                SELECT DATE_FORMAT(expiry_date, "%Y-%m-01") AS month_ref, COUNT(*) AS total
                FROM certificates
                WHERE expiry_date IS NOT NULL
                GROUP BY DATE_FORMAT(expiry_date, "%Y-%m-01")
            ) AS monthly_stats
            ORDER BY month_ref ASC
            LIMIT 6';

        return $this->fetchAllWithDiagnostics($sql, [], 'Certificate::byMonth');
    }

    public function alerts(): array
    {
        $stmt = $this->db->query('SELECT cert.id, comp.trade_name, ct.name AS certificate_type_name, cert.expiry_date, cert.status
            FROM certificates cert
            INNER JOIN companies comp ON comp.id = cert.company_id
            INNER JOIN certificate_types ct ON ct.id = cert.certificate_type_id
            WHERE cert.status IN ("Vencida", "Proxima do vencimento")
            ORDER BY cert.expiry_date ASC LIMIT 8');
        return $stmt->fetchAll();
    }

    public function companiesWithIssues(): array
    {
        $sql = 'SELECT comp.id, comp.trade_name, comp.legal_name,
            SUM(CASE WHEN cert.status IN ("Vencida", "Pendente") THEN 1 ELSE 0 END) AS issues
            FROM companies comp
            LEFT JOIN certificates cert ON cert.company_id = comp.id
            GROUP BY comp.id, comp.trade_name, comp.legal_name
            HAVING issues > 0
            ORDER BY issues DESC, comp.legal_name ASC LIMIT 6';

        return $this->fetchAllWithDiagnostics($sql, [], 'Certificate::companiesWithIssues');
    }

    public function reportData(array $filters = []): array
    {
        return $this->all($filters);
    }

    public function overdueCountByCompany(): array
    {
        $sql = 'SELECT comp.id, comp.trade_name, COUNT(cert.id) AS total
            FROM certificates cert
            INNER JOIN companies comp ON comp.id = cert.company_id
            WHERE cert.status = "Vencida"
            GROUP BY comp.id, comp.trade_name
            ORDER BY total DESC, comp.trade_name ASC LIMIT 5';

        return $this->fetchAllWithDiagnostics($sql, [], 'Certificate::overdueCountByCompany');
    }

    private function calculateStatus(?string $expiryDate, int $alertDays): string
    {
        if (!$expiryDate) {
            return 'Pendente';
        }

        $today = strtotime(date('Y-m-d'));
        $expiry = strtotime($expiryDate);
        if ($expiry === false) {
            return 'Pendente';
        }

        if ($expiry < $today) {
            return 'Vencida';
        }

        $days = (int) floor(($expiry - $today) / 86400);
        if ($days <= max($alertDays, 0)) {
            return 'Proxima do vencimento';
        }

        return 'Vigente';
    }

    private function markPreviousAsRenewed(int $currentId, int $companyId, int $typeId, ?string $currentExpiryDate): void
    {
        if (!$currentExpiryDate) {
            return;
        }

        $stmt = $this->db->prepare('UPDATE certificates SET status = "Renovada", updated_at = NOW() WHERE company_id = :company_id AND certificate_type_id = :certificate_type_id AND id <> :id AND expiry_date IS NOT NULL AND expiry_date <= :expiry_date');
        $stmt->execute([
            'company_id' => $companyId,
            'certificate_type_id' => $typeId,
            'id' => $currentId,
            'expiry_date' => $currentExpiryDate,
        ]);
    }

    private function addHistory(int $certificateId, string $action, string $details): void
    {
        $stmt = $this->db->prepare('INSERT INTO certificate_history (certificate_id, user_id, action, details, created_at) VALUES (:certificate_id, :user_id, :action, :details, NOW())');
        $stmt->execute([
            'certificate_id' => $certificateId,
            'user_id' => Auth::id(),
            'action' => $action,
            'details' => $details,
        ]);
    }

    private function fetchAllWithDiagnostics(string $sql, array $params, string $queryName): array
    {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            Logger::error('Falha em consulta SQL agrupada.', [
                'query' => $queryName,
                'sql_mode' => Database::sqlMode(),
                'only_full_group_by' => Database::isOnlyFullGroupByEnabled(),
                'sql' => preg_replace('/\s+/', ' ', trim($sql)),
                'params' => $params,
                'error' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
