<div class="panel p-6 rounded-2xl">
    <h2 style="margin:0 0 .5rem; font-size:1.8rem;">Recuperar acesso</h2>
    <p class="subtitle">Gere um link seguro de redefinicao. A estrutura esta pronta para futuro envio automatico por e-mail.</p>
    <?php if (!empty($emailSent)): ?>
        <div class="alert alert-success mt-4">Se o e-mail existir, um token de recuperacao foi gerado.</div>
    <?php endif; ?>
    <?php if (!empty($resetLink)): ?>
        <div class="alert alert-success">Link gerado: <a href="<?= e($resetLink) ?>" class="link-accent">Abrir redefinicao</a></div>
    <?php endif; ?>
    <form method="post" action="<?= e(app_url('/forgot-password')) ?>">
        <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
        <div class="form-group mb-4">
            <label class="label">E-mail do usuario</label>
            <input class="input" type="email" name="email" placeholder="usuario@empresa.com.br" required>
        </div>
        <div class="toolbar">
            <button class="btn btn-primary" type="submit">Gerar token</button>
            <a class="btn btn-secondary" href="<?= e(app_url('/login')) ?>">Voltar ao login</a>
        </div>
    </form>
</div>
