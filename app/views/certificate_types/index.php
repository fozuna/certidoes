<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Tipos de certidao</h2>
        <div class="subtitle">Catalogo de obrigacoes, emissores e regras de alerta.</div>
    </div>
    <?php if (can_manage()): ?>
        <a class="btn btn-primary" href="<?= e(app_url('/certificate-types/create')) ?>">Novo tipo</a>
    <?php endif; ?>
</div>
<form method="get" class="card card-body mb-6">
    <div class="filters">
        <div class="form-group">
            <label class="label">Busca</label>
            <input class="input" type="text" name="search" value="<?= e((string) Request::query('search', '')) ?>" placeholder="Tipo ou orgao emissor">
        </div>
        <div class="form-group">
            <label class="label">Status</label>
            <select class="select" name="is_active">
                <option value="">Todos</option>
                <option value="1" <?= Request::query('is_active') === '1' ? 'selected' : '' ?>>Ativo</option>
                <option value="0" <?= Request::query('is_active') === '0' ? 'selected' : '' ?>>Inativo</option>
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
            <thead><tr><th>Tipo</th><th>Orgao</th><th>Periodicidade</th><th>Alerta</th><th>Acoes</th></tr></thead>
            <tbody>
            <?php foreach ($types as $item): ?>
                <?php
                $deleteBlocked = (int) $item['certificates_count'] > 0;
                $deleteReason = $deleteBlocked
                    ? 'Existem ' . (int) $item['certificates_count'] . ' certidoes vinculadas a este tipo.'
                    : '';
                ?>
                <tr>
                    <td>
                        <div class="font-semibold"><?= e($item['name']) ?></div>
                        <div class="text-sm text-muted"><?= e($item['description']) ?></div>
                    </td>
                    <td><?= e($item['issuing_body']) ?></td>
                    <td><?= e($item['periodicity_days'] ? $item['periodicity_days'] . ' dias' : 'Sob demanda') ?></td>
                    <td>
                        <div class="text-sm"><?= e((string) $item['alert_days']) ?> dias</div>
                        <div class="text-xs text-muted"><?= e((int) $item['is_required'] === 1 ? 'Obrigatoria' : 'Opcional') ?> | <?= e((int) $item['is_active'] === 1 ? 'Ativa' : 'Inativa') ?></div>
                    </td>
                    <td>
                        <?php if (can_manage()): ?>
                            <div class="action-group">
                                <a class="<?= e(action_button_class('view')) ?>" href="<?= e(app_url('/certificate-types/view/' . $item['id'])) ?>">Visualizar</a>
                                <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/certificate-types/edit/' . $item['id'])) ?>">Editar</a>
                                <button
                                    type="button"
                                    class="<?= e(action_button_class('delete')) ?> js-delete-trigger<?= $deleteBlocked ? ' is-disabled' : '' ?>"
                                    data-delete-action="<?= e(app_url('/certificate-types/destroy/' . $item['id'])) ?>"
                                    data-delete-id="<?= e((string) $item['id']) ?>"
                                    data-delete-label="<?= e($item['name'] . ' - ' . $item['issuing_body']) ?>"
                                    <?= delete_button_attrs($deleteBlocked, $deleteReason) ?>
                                >Excluir</button>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">Somente leitura</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$types): ?>
                <tr><td colspan="5"><div class="empty-state">Nenhum tipo encontrado.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
