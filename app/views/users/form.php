<?php $entity = $user ?? []; ?>
<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;"><?= e($user ? 'Editar usuario' : 'Novo usuario') ?></h2>
        <div class="subtitle">Controle de acesso por perfis Administrador, Gestor e Visualizador.</div>
    </div>
    <a class="btn btn-secondary" href="<?= e(app_url('/users')) ?>">Voltar</a>
</div>
<div class="card">
    <div class="card-body">
        <form method="post" action="<?= e(app_url($user ? '/users/update/' . $user['id'] : '/users/store')) ?>">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label class="label">Nome completo</label>
                    <input class="input" name="name" value="<?= e(old('name', $entity['name'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">E-mail</label>
                    <input class="input" type="email" name="email" value="<?= e(old('email', $entity['email'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Perfil</label>
                    <?php $role = old('role', $entity['role'] ?? 'Gestor'); ?>
                    <select class="select" name="role">
                        <option value="Administrador" <?= $role === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                        <option value="Gestor" <?= $role === 'Gestor' ? 'selected' : '' ?>>Gestor</option>
                        <option value="Visualizador" <?= $role === 'Visualizador' ? 'selected' : '' ?>>Visualizador</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="label">Status</label>
                    <?php $active = (string) old('is_active', (string) ($entity['is_active'] ?? '1')); ?>
                    <select class="select" name="is_active">
                        <option value="1" <?= $active === '1' ? 'selected' : '' ?>>Ativo</option>
                        <option value="0" <?= $active === '0' ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="label">Senha <?= $user ? '(preencha somente para alterar)' : '' ?></label>
                    <input class="input" type="password" name="password" <?= $user ? '' : 'required' ?>>
                </div>
                <div class="form-group">
                    <label class="label">Confirmacao da senha</label>
                    <input class="input" type="password" name="password_confirmation" <?= $user ? '' : 'required' ?>>
                </div>
            </div>
            <div class="toolbar mt-6">
                <button class="btn btn-primary" type="submit">Salvar usuario</button>
                <a class="btn btn-secondary" href="<?= e(app_url('/users')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
