<?php

class Setting extends Model
{
    public function all(): array
    {
        try {
            $stmt = $this->db->query('SELECT setting_key, setting_value FROM settings ORDER BY setting_key ASC');
            $pairs = $stmt->fetchAll();
            $settings = [];
            foreach ($pairs as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }

            return $settings;
        } catch (Throwable $exception) {
            Logger::error('Falha ao carregar configuracoes dinamicas.', [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return [];
        }
    }

    public function updateMany(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO settings (setting_key, setting_value, updated_at) VALUES (:setting_key, :setting_value, NOW()) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()');
        foreach ($data as $key => $value) {
            $stmt->execute([
                'setting_key' => $key,
                'setting_value' => trim((string) $value),
            ]);
        }
    }
}
