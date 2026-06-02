<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Visualizar empresa</h2>
        <div class="subtitle">Consulta consolidada dos dados cadastrais e de contato da empresa.</div>
    </div>
    <div class="action-group">
        <?php if (can_manage()): ?>
            <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/companies/edit/' . $company['id'])) ?>">Editar</a>
        <?php endif; ?>
        <a class="btn btn-secondary" href="<?= e(app_url('/companies')) ?>">Voltar</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="metric-detail-grid">
            <div class="form-group full"><label class="label">Razao social</label><div class="input"><?= e($company['legal_name']) ?></div></div>
            <div class="form-group"><label class="label">Nome fantasia</label><div class="input"><?= e($company['trade_name']) ?></div></div>
            <div class="form-group"><label class="label">CNPJ</label><div class="input"><?= e(format_cnpj($company['cnpj'])) ?></div></div>
            <div class="form-group"><label class="label">Responsavel</label><div class="input"><?= e($company['responsible_name']) ?></div></div>
            <div class="form-group"><label class="label">E-mail</label><div class="input"><?= e($company['email']) ?></div></div>
            <div class="form-group"><label class="label">Telefone</label><div class="input"><?= e($company['phone']) ?></div></div>
            <div class="form-group"><label class="label">Status</label><div class="input"><?= e($company['status']) ?></div></div>
            <div class="form-group"><label class="label">Atualizado em</label><div class="input"><?= e(date('d/m/Y H:i', strtotime((string) $company['updated_at']))) ?></div></div>
        </div>
    </div>
</div>
