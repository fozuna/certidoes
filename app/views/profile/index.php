<div class="grid-2">
    <div class="card">
        <div class="card-body">
            <div class="section-title">
                <div>
                    <h2 style="margin:0; font-size:1.6rem;">Meu perfil</h2>
                    <div class="subtitle">Atualize os dados do usuario autenticado.</div>
                </div>
            </div>
            <form method="post" action="<?= e(app_url('/profile/update')) ?>">
                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="label">Nome</label>
                        <input class="input" name="name" value="<?= e($user['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="label">E-mail</label>
                        <input class="input" type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="label">Perfil</label>
                        <div class="input"><?= e($user['role'] ?? '') ?></div>
                    </div>
                    <div class="form-group">
                        <label class="label">Status</label>
                        <div class="input"><?= e((int) ($user['is_active'] ?? 0) === 1 ? 'Ativo' : 'Inativo') ?></div>
                    </div>
                </div>
                <div class="toolbar mt-6"><button class="btn btn-primary" type="submit">Salvar perfil</button></div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="section-title">
                <div>
                    <h2 style="margin:0; font-size:1.6rem;">Alterar senha</h2>
                    <div class="subtitle">Troca segura com validacao da senha atual.</div>
                </div>
            </div>
            <form method="post" action="<?= e(app_url('/profile/password')) ?>">
                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                <div class="form-group mb-4"><label class="label">Senha atual</label><input class="input" type="password" name="current_password" required></div>
                <div class="form-group mb-4"><label class="label">Nova senha</label><input class="input" type="password" name="password" required></div>
                <div class="form-group mb-4"><label class="label">Confirmacao da nova senha</label><input class="input" type="password" name="password_confirmation" required></div>
                <div class="toolbar"><button class="btn btn-primary" type="submit">Atualizar senha</button></div>
            </form>
        </div>
    </div>
</div>
