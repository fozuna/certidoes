<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Usuarios do sistema</h2>
        <div class="subtitle">Gestao de perfis, acessos, exclusao segura e ativacao de contas.</div>
    </div>
    <?php if (can_manage()): ?>
        <a class="btn btn-primary" href="<?= e(app_url('/users/create')) ?>">Novo usuario</a>
    <?php endif; ?>
</div>
<form method="get" class="card card-body mb-6">
    <div class="filters">
        <div class="form-group">
            <label class="label">Busca</label>
            <input class="input" type="text" name="search" value="<?= e((string) Request::query('search', '')) ?>" placeholder="Nome ou e-mail">
        </div>
        <div class="form-group">
            <label class="label">Status</label>
            <select class="select" name="status">
                <option value="">Todos</option>
                <option value="1" <?= Request::query('status') === '1' ? 'selected' : '' ?>>Ativo</option>
                <option value="0" <?= Request::query('status') === '0' ? 'selected' : '' ?>>Inativo</option>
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
            <thead>
            <tr>
                <th>Usuario</th>
                <th>Perfil</th>
                <th>Status</th>
                <th>Ultimo acesso</th>
                <th>Acoes</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $item): ?>
                <?php
                $deleteBlocked = (int) $item['dependency_count'] > 0 || (int) $item['id'] === (int) Auth::id();
                $deleteReason = (int) $item['id'] === (int) Auth::id()
                    ? 'Nao e permitido excluir o proprio usuario autenticado.'
                    : ((int) $item['dependency_count'] > 0
                        ? 'Existem ' . (int) $item['dependency_count'] . ' vinculos de auditoria ou historico para este usuario.'
                        : '');
                ?>
                <tr>
                    <td>
                        <div class="font-semibold"><?= e($item['name']) ?></div>
                        <div class="text-sm text-muted"><?= e($item['email']) ?></div>
                    </td>
                    <td><?= e($item['role']) ?></td>
                    <td><span class="<?= e((int) $item['is_active'] === 1 ? 'badge badge-success' : 'badge badge-muted') ?>"><?= e((int) $item['is_active'] === 1 ? 'Ativo' : 'Inativo') ?></span></td>
                    <td><?= e($item['last_login_at'] ? date('d/m/Y H:i', strtotime((string) $item['last_login_at'])) : '-') ?></td>
                    <td>
                        <?php if (can_manage()): ?>
                            <div class="action-group">
                                <a class="<?= e(action_button_class('view')) ?>" href="<?= e(app_url('/users/view/' . $item['id'])) ?>">Visualizar</a>
                                <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/users/edit/' . $item['id'])) ?>">Editar</a>
                                <form method="post" action="<?= e(app_url('/users/toggle/' . $item['id'])) ?>">
                                    <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                                    <button class="<?= e(action_button_class('status')) ?>" type="submit">Alternar Status</button>
                                </form>
                                <button
                                    type="button"
                                    class="<?= e(action_button_class('delete')) ?> js-delete-trigger<?= $deleteBlocked ? ' is-disabled' : '' ?>"
                                    data-delete-action="<?= e(app_url('/users/destroy/' . $item['id'])) ?>"
                                    data-delete-id="<?= e((string) $item['id']) ?>"
                                    data-delete-label="<?= e($item['name'] . ' (' . $item['email'] . ')') ?>"
                                    <?= delete_button_attrs($deleteBlocked, $deleteReason) ?>
                                >Excluir</button>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">Somente leitura</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?>
                <tr><td colspan="5"><div class="empty-state">Nenhum usuario encontrado.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
