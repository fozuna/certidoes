<div class="panel p-6 rounded-2xl">
    <div class="section-title">
        <div>
            <div class="login-mobile-brand">
                <img class="brand-logo brand-logo-login-mobile" src="<?= e(app_url('/public/assets/images/logo1.png')) ?>" alt="Logomarca Controle de Certidoes">
                <div class="login-mobile-title">CONTROLE DE CERTID&Otilde;ES</div>
            </div>
            <h2 style="margin:0; font-size:1.8rem;">Acessar plataforma</h2>
            <div class="subtitle">Entre com suas credenciais para visualizar vencimentos, documentos e indicadores.</div>
        </div>
    </div>
    <form method="post" action="<?= e(app_url('/login')) ?>">
        <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
        <div class="form-group mb-4">
            <label class="label">E-mail</label>
            <input class="input" type="email" name="email" value="<?= e(old('email')) ?>" placeholder="seu@email.com.br" required>
        </div>
        <div class="form-group mb-4">
            <label class="label">Senha</label>
            <input class="input" type="password" name="password" placeholder="Digite sua senha" required>
        </div>
        <button class="btn btn-primary w-full" type="submit">Entrar no sistema</button>
    </form>
</div>
