<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Certidoes empresariais</h2>
        <div class="subtitle">Controle de documentos, vencimentos, anexos e rastreabilidade historica.</div>
    </div>
    <?php if (can_manage()): ?>
        <a class="btn btn-primary" href="<?= e(app_url('/certificates/create')) ?>">Nova certidao</a>
    <?php endif; ?>
</div>
<form method="get" class="card card-body mb-6">
    <div class="filters">
        <div class="form-group">
            <label class="label">Empresa</label>
            <select class="select" name="company_id">
                <option value="">Todas</option>
                <?php foreach ($companies as $company): ?>
                    <option value="<?= e((string) $company['id']) ?>" <?= Request::query('company_id') == $company['id'] ? 'selected' : '' ?>><?= e($company['trade_name'] ?: $company['legal_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="label">Tipo</label>
            <select class="select" name="certificate_type_id">
                <option value="">Todos</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= e((string) $type['id']) ?>" <?= Request::query('certificate_type_id') == $type['id'] ? 'selected' : '' ?>><?= e($type['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="label">Status</label>
            <select class="select" name="status">
                <option value="">Todos</option>
                <?php foreach (['Vigente','Proxima do vencimento','Vencida','Pendente','Renovada'] as $status): ?>
                    <option value="<?= e($status) ?>" <?= Request::query('status') === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="label">Periodo inicial</label>
            <input class="input" type="date" name="period_start" value="<?= e((string) Request::query('period_start', '')) ?>">
        </div>
        <div class="form-group">
            <label class="label">Periodo final</label>
            <input class="input" type="date" name="period_end" value="<?= e((string) Request::query('period_end', '')) ?>">
        </div>
    </div>
    <div class="filters mt-4">
        <div class="form-group">
            <label class="label">Busca livre</label>
            <input class="input" type="text" name="search" value="<?= e((string) Request::query('search', '')) ?>" placeholder="Numero ou empresa">
        </div>
        <div class="form-group" style="align-self:end;">
            <button class="btn btn-secondary" type="submit">Aplicar filtros</button>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Empresa</th><th>Tipo</th><th>Periodo</th><th>Status</th><th>Responsavel</th><th>Acoes</th></tr></thead>
            <tbody>
            <?php foreach ($certificates as $item): ?>
                <tr>
                    <td>
                        <div class="font-semibold"><?= e($item['trade_name'] ?: $item['legal_name']) ?></div>
                        <div class="text-sm text-muted"><?= e(format_cnpj($item['cnpj'])) ?> | N. <?= e($item['number']) ?></div>
                    </td>
                    <td>
                        <div class="font-semibold"><?= e($item['certificate_type_name']) ?></div>
                        <div class="text-sm text-muted"><?= e($item['issuing_body']) ?></div>
                    </td>
                    <td>
                        <div class="text-sm">Emissao: <?= e(format_date($item['issue_date'])) ?></div>
                        <div class="text-sm text-muted">Vencimento: <?= e(format_date($item['expiry_date'])) ?></div>
                    </td>
                    <td><span class="<?= e(status_badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                    <td><?= e($item['responsible_name']) ?></td>
                    <td>
                        <?php if (can_manage()): ?>
                            <div class="action-group">
                                <a class="<?= e(action_button_class('view')) ?>" href="<?= e(app_url('/certificates/view/' . $item['id'])) ?>">Visualizar</a>
                                <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/certificates/edit/' . $item['id'])) ?>">Editar</a>
                                <button
                                    type="button"
                                    class="<?= e(action_button_class('delete')) ?> js-delete-trigger"
                                    data-delete-action="<?= e(app_url('/certificates/destroy/' . $item['id'])) ?>"
                                    data-delete-id="<?= e((string) $item['id']) ?>"
                                    data-delete-label="<?= e($item['number'] . ' - ' . ($item['trade_name'] ?: $item['legal_name'])) ?>"
                                    <?= delete_button_attrs(false) ?>
                                >Excluir</button>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">Somente leitura</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$certificates): ?>
                <tr><td colspan="6"><div class="empty-state">Nenhuma certidao encontrada para os filtros atuais.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
