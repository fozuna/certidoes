<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Empresas</h2>
        <div class="subtitle">Cadastro centralizado das empresas monitoradas.</div>
    </div>
    <?php if (can_manage()): ?>
        <a class="btn btn-primary" href="<?= e(app_url('/companies/create')) ?>">Nova empresa</a>
    <?php endif; ?>
</div>
<form method="get" class="card card-body mb-6">
    <div class="filters">
        <div class="form-group">
            <label class="label">Busca</label>
            <input class="input" type="text" name="search" value="<?= e((string) Request::query('search', '')) ?>" placeholder="Razao, fantasia ou CNPJ">
        </div>
        <div class="form-group">
            <label class="label">Status</label>
            <select class="select" name="status">
                <option value="">Todos</option>
                <option value="Ativa" <?= Request::query('status') === 'Ativa' ? 'selected' : '' ?>>Ativa</option>
                <option value="Inativa" <?= Request::query('status') === 'Inativa' ? 'selected' : '' ?>>Inativa</option>
            </select>
        </div>
        <div class="form-group" style="align-self:end;">
            <button class="btn btn-secondary" type="submit">Filtrar</button>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Empresa</th><th>CNPJ</th><th>Status</th><th>Indicadores</th><th>Acoes</th></tr></thead>
            <tbody>
            <?php foreach ($companies as $item): ?>
                <?php
                $deleteBlocked = (int) $item['certificates_count'] > 0;
                $deleteReason = $deleteBlocked
                    ? 'Existem ' . (int) $item['certificates_count'] . ' certidoes vinculadas a esta empresa.'
                    : '';
                ?>
                <tr>
                    <td>
                        <div class="font-semibold"><?= e($item['trade_name']) ?></div>
                        <div class="text-sm text-muted"><?= e($item['legal_name']) ?></div>
                    </td>
                    <td><?= e(format_cnpj($item['cnpj'])) ?></td>
                    <td><span class="<?= e($item['status'] === 'Ativa' ? 'badge badge-success' : 'badge badge-muted') ?>"><?= e($item['status']) ?></span></td>
                    <td>
                        <div class="text-sm">Total: <?= e((string) $item['certificates_count']) ?></div>
                        <div class="text-xs text-muted">Vencidas: <?= e((string) $item['expired_count']) ?> | Alerta: <?= e((string) $item['warning_count']) ?></div>
                    </td>
                    <td>
                        <?php if (can_manage()): ?>
                            <div class="action-group">
                                <a class="<?= e(action_button_class('view')) ?>" href="<?= e(app_url('/companies/view/' . $item['id'])) ?>">Visualizar</a>
                                <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/companies/edit/' . $item['id'])) ?>">Editar</a>
                                <button
                                    type="button"
                                    class="<?= e(action_button_class('delete')) ?> js-delete-trigger<?= $deleteBlocked ? ' is-disabled' : '' ?>"
                                    data-delete-action="<?= e(app_url('/companies/destroy/' . $item['id'])) ?>"
                                    data-delete-id="<?= e((string) $item['id']) ?>"
                                    data-delete-label="<?= e($item['trade_name'] . ' - ' . format_cnpj($item['cnpj'])) ?>"
                                    <?= delete_button_attrs($deleteBlocked, $deleteReason) ?>
                                >Excluir</button>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">Somente leitura</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$companies): ?>
                <tr><td colspan="5"><div class="empty-state">Nenhuma empresa encontrada.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
