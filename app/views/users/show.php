<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Visualizar usuario</h2>
        <div class="subtitle">Consulta segura do cadastro e das informacoes principais do usuario.</div>
    </div>
    <div class="action-group">
        <a class="<?= e(action_button_class('edit')) ?>" href="<?= e(app_url('/users/edit/' . $user['id'])) ?>">Editar</a>
        <a class="btn btn-secondary" href="<?= e(app_url('/users')) ?>">Voltar</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="metric-detail-grid">
            <div class="form-group"><label class="label">Nome</label><div class="input"><?= e($user['name']) ?></div></div>
            <div class="form-group"><label class="label">E-mail</label><div class="input"><?= e($user['email']) ?></div></div>
            <div class="form-group"><label class="label">Perfil</label><div class="input"><?= e($user['role']) ?></div></div>
            <div class="form-group"><label class="label">Status</label><div class="input"><?= e((int) $user['is_active'] === 1 ? 'Ativo' : 'Inativo') ?></div></div>
            <div class="form-group"><label class="label">Ultimo acesso</label><div class="input"><?= e($user['last_login_at'] ? date('d/m/Y H:i', strtotime((string) $user['last_login_at'])) : '-') ?></div></div>
            <div class="form-group"><label class="label">Atualizado em</label><div class="input"><?= e(date('d/m/Y H:i', strtotime((string) $user['updated_at']))) ?></div></div>
        </div>
    </div>
</div>
