<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Visualizar tipo de certidao</h2>
        <div class="subtitle">Consulta das regras de periodicidade, alerta e obrigatoriedade.</div>
    </div>
    <div class="action-group">
        <?php if (can_manage()): ?>
            <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/certificate-types/edit/' . $type['id'])) ?>">Editar</a>
        <?php endif; ?>
        <a class="btn btn-secondary" href="<?= e(app_url('/certificate-types')) ?>">Voltar</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="metric-detail-grid">
            <div class="form-group"><label class="label">Nome</label><div class="input"><?= e($type['name']) ?></div></div>
            <div class="form-group"><label class="label">Orgao emissor</label><div class="input"><?= e($type['issuing_body']) ?></div></div>
            <div class="form-group"><label class="label">Periodicidade</label><div class="input"><?= e($type['periodicity_days'] ? $type['periodicity_days'] . ' dias' : 'Sob demanda') ?></div></div>
            <div class="form-group"><label class="label">Dias para alerta</label><div class="input"><?= e((string) $type['alert_days']) ?></div></div>
            <div class="form-group"><label class="label">Obrigatoriedade</label><div class="input"><?= e((int) $type['is_required'] === 1 ? 'Obrigatoria' : 'Opcional') ?></div></div>
            <div class="form-group"><label class="label">Status</label><div class="input"><?= e((int) $type['is_active'] === 1 ? 'Ativo' : 'Inativo') ?></div></div>
            <div class="form-group full"><label class="label">Descricao</label><div class="textarea"><?= nl2br(e($type['description'])) ?></div></div>
        </div>
    </div>
</div>
