<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Detalhes da certidao</h2>
        <div class="subtitle">Visao consolidada do documento, validade, responsavel e trilha de alteracoes.</div>
    </div>
    <div class="action-group">
        <?php if (can_manage()): ?>
            <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/certificates/edit/' . $certificate['id'])) ?>">Editar</a>
            <button
                type="button"
                class="<?= e(action_button_class('delete')) ?> js-delete-trigger"
                data-delete-action="<?= e(app_url('/certificates/destroy/' . $certificate['id'])) ?>"
                data-delete-id="<?= e((string) $certificate['id']) ?>"
                data-delete-label="<?= e($certificate['number'] . ' - ' . ($certificate['trade_name'] ?: $certificate['legal_name'])) ?>"
                <?= delete_button_attrs(false) ?>
            >Excluir</button>
        <?php endif; ?>
        <a class="btn btn-secondary" href="<?= e(app_url('/certificates')) ?>">Voltar</a>
    </div>
</div>
<div class="grid-2">
    <div class="card">
        <div class="card-body">
            <div class="inline-list mb-6">
                <div class="inline-stat"><strong>Empresa:</strong> <?= e($certificate['trade_name'] ?: $certificate['legal_name']) ?></div>
                <div class="inline-stat"><strong>CNPJ:</strong> <?= e(format_cnpj($certificate['cnpj'])) ?></div>
                <div class="inline-stat"><strong>Status:</strong> <span class="<?= e(status_badge_class($certificate['status'])) ?>"><?= e($certificate['status']) ?></span></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label class="label">Tipo</label><div class="input"><?= e($certificate['certificate_type_name']) ?></div></div>
                <div class="form-group"><label class="label">Orgao emissor</label><div class="input"><?= e($certificate['issuing_body']) ?></div></div>
                <div class="form-group"><label class="label">Numero</label><div class="input"><?= e($certificate['number']) ?></div></div>
                <div class="form-group"><label class="label">Responsavel</label><div class="input"><?= e($certificate['responsible_name']) ?></div></div>
                <div class="form-group"><label class="label">Emissao</label><div class="input"><?= e(format_date($certificate['issue_date'])) ?></div></div>
                <div class="form-group"><label class="label">Vencimento</label><div class="input"><?= e(format_date($certificate['expiry_date'])) ?></div></div>
                <div class="form-group full"><label class="label">Observacoes</label><div class="textarea"><?= nl2br(e($certificate['notes'] ?: '-')) ?></div></div>
                <div class="form-group full"><label class="label">Arquivo</label>
                    <?php if (!empty($certificate['file_name'])): ?>
                        <a class="file-link" target="_blank" href="<?= e(app_url('/public/uploads/certidoes/' . $certificate['file_name'])) ?>">Abrir documento anexado</a>
                    <?php else: ?>
                        <div class="text-muted">Nenhum arquivo anexado.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="card-header">
                <div>
                    <div class="font-bold">Historico de alteracoes</div>
                    <div class="subtitle">Eventos gravados sempre que a certidao e manipulada.</div>
                </div>
            </div>
            <div class="timeline">
                <?php foreach ($history as $event): ?>
                    <div class="timeline-item">
                        <div class="font-semibold"><?= e($event['action']) ?></div>
                        <div class="text-sm text-muted"><?= e($event['details']) ?></div>
                        <div class="text-xs text-muted"><?= e($event['user_name'] ?? 'Sistema') ?> em <?= e(date('d/m/Y H:i', strtotime((string) $event['created_at']))) ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$history): ?>
                    <div class="empty-state">Nenhum historico disponivel.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
