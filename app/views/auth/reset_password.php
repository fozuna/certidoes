<div class="panel p-6 rounded-2xl">
    <h2 style="margin:0 0 .5rem; font-size:1.8rem;">Redefinir senha</h2>
    <p class="subtitle">Informe a nova senha do usuario com confirmacao.</p>
    <form method="post" action="<?= e(app_url('/reset-password/' . $token)) ?>">
        <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
        <div class="form-group mb-4">
            <label class="label">Nova senha</label>
            <input class="input" type="password" name="password" required>
        </div>
        <div class="form-group mb-6">
            <label class="label">Confirmacao da senha</label>
            <input class="input" type="password" name="password_confirmation" required>
        </div>
        <div class="toolbar">
            <button class="btn btn-primary" type="submit">Salvar nova senha</button>
            <a class="btn btn-secondary" href="<?= e(app_url('/login')) ?>">Cancelar</a>
        </div>
    </form>
</div>
