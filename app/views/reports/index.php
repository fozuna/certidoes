<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Relatorios gerenciais</h2>
        <div class="subtitle">Filtros por empresa, tipo, periodo e status com exportacao local.</div>
    </div>
    <div class="toolbar">
        <a class="btn btn-secondary" href="<?= e(app_url('/reports/export/excel?' . http_build_query($filters))) ?>">Exportar Excel</a>
        <a class="btn btn-primary" href="<?= e(app_url('/reports/export/pdf?' . http_build_query($filters))) ?>">Exportar PDF</a>
    </div>
</div>
<form method="get" class="card card-body mb-6">
    <div class="filters">
        <div class="form-group">
            <label class="label">Empresa</label>
            <select class="select" name="company_id">
                <option value="">Todas</option>
                <?php foreach ($companies as $company): ?>
                    <option value="<?= e((string) $company['id']) ?>" <?= ($filters['company_id'] ?? '') == $company['id'] ? 'selected' : '' ?>><?= e($company['trade_name'] ?: $company['legal_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="label">Tipo</label>
            <select class="select" name="certificate_type_id">
                <option value="">Todos</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= e((string) $type['id']) ?>" <?= ($filters['certificate_type_id'] ?? '') == $type['id'] ? 'selected' : '' ?>><?= e($type['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="label">Status</label>
            <select class="select" name="status">
                <option value="">Todos</option>
                <?php foreach (['Vigente','Proxima do vencimento','Vencida','Pendente','Renovada'] as $status): ?>
                    <option value="<?= e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="label">Data inicial</label>
            <input class="input" type="date" name="period_start" value="<?= e((string) ($filters['period_start'] ?? '')) ?>">
        </div>
        <div class="form-group">
            <label class="label">Data final</label>
            <input class="input" type="date" name="period_end" value="<?= e((string) ($filters['period_end'] ?? '')) ?>">
        </div>
    </div>
    <div class="filters mt-4">
        <div class="form-group">
            <label class="label">Busca livre</label>
            <input class="input" name="search" value="<?= e((string) ($filters['search'] ?? '')) ?>" placeholder="Numero ou empresa">
        </div>
        <div class="form-group" style="align-self:end;">
            <button class="btn btn-secondary" type="submit">Atualizar relatorio</button>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Empresa</th><th>Tipo</th><th>Numero</th><th>Vencimento</th><th>Status</th><th>Responsavel</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['trade_name'] ?: $row['legal_name']) ?></td>
                    <td><?= e($row['certificate_type_name']) ?></td>
                    <td><?= e($row['number']) ?></td>
                    <td><?= e(format_date($row['expiry_date'])) ?></td>
                    <td><span class="<?= e(status_badge_class($row['status'])) ?>"><?= e($row['status']) ?></span></td>
                    <td><?= e($row['responsible_name']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="6"><div class="empty-state">Nenhum dado encontrado para exportacao.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
