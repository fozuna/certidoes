<?php

class ActivityLog extends Model
{
    public function add(string $module, string $action, string $description, ?int $entityId = null): void
    {
        $stmt = $this->db->prepare('INSERT INTO activity_logs (user_id, module, action, entity_id, description, ip_address, created_at) VALUES (:user_id, :module, :action, :entity_id, :description, :ip_address, NOW())');
        $stmt->execute([
            'user_id' => Auth::id(),
            'module' => $module,
            'action' => $action,
            'entity_id' => $entityId,
            'description' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        ]);
    }

    public function recent(int $limit = 8): array
    {
        try {
            $stmt = $this->db->prepare('SELECT al.*, u.name AS user_name FROM activity_logs al LEFT JOIN users u ON u.id = al.user_id ORDER BY al.created_at DESC LIMIT :lim');
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Throwable $exception) {
            Logger::error('Falha ao carregar atividade recente.', [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return [];
        }
    }
}
