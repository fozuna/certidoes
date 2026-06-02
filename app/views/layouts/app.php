<?php
$settingsBag = class_exists('Setting') ? (new Setting())->all() : [];
$currentUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($title ?? '') . ' | ' . Config::get('APP_NAME')) ?></title>
    <link rel="stylesheet" href="<?= e(app_url('/public/assets/css/tailwind.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('/public/assets/css/app.css')) ?>">
</head>
<body>
<div class="page-shell">
    <aside class="sidebar" aria-label="Menu principal">
        <div class="sidebar-brand">
            <div>
                <img class="brand-logo brand-logo-sidebar" src="<?= e(app_url('/public/assets/images/logo1.png')) ?>" alt="Logomarca Controle de Certidoes">
                <div class="sidebar-brand-title">CONTROLE DE CERTID&Otilde;ES</div>
            </div>
        </div>

        <nav>
            <a class="<?= e(active_menu('/dashboard')) ?>" href="<?= e(app_url('/dashboard')) ?>">Dashboard</a>
            <a class="<?= e(active_menu('/users')) ?>" href="<?= e(app_url('/users')) ?>">Usuarios</a>
            <a class="<?= e(active_menu('/companies')) ?>" href="<?= e(app_url('/companies')) ?>">Empresas</a>
            <a class="<?= e(active_menu('/certificate-types')) ?>" href="<?= e(app_url('/certificate-types')) ?>">Tipos de certidao</a>
            <a class="<?= e(active_menu('/certificates')) ?>" href="<?= e(app_url('/certificates')) ?>">Certidoes</a>
            <a class="<?= e(active_menu('/reports')) ?>" href="<?= e(app_url('/reports')) ?>">Relatorios</a>
            <a class="<?= e(active_menu('/profile')) ?>" href="<?= e(app_url('/profile')) ?>">Perfil</a>
            <?php if (is_admin()): ?>
                <a class="<?= e(active_menu('/settings')) ?>" href="<?= e(app_url('/settings')) ?>">Configuracoes</a>
            <?php endif; ?>
            <a class="menu-link" href="<?= e(app_url('/logout')) ?>">Sair</a>
        </nav>
    </aside>

    <button type="button" class="sidebar-backdrop" data-toggle-sidebar aria-label="Fechar menu"></button>

    <main class="content">
        <header class="topbar">
            <div class="flex items-center gap-4">
                <button type="button" class="btn btn-secondary mobile-toggle" data-toggle-sidebar aria-label="Abrir menu lateral">Menu</button>
                <div>
                    <div class="font-bold"><?= e($title ?? 'Painel') ?></div>
                    <div class="subtitle"><?= e($settingsBag['dashboard_message'] ?? 'Operacao, rastreabilidade e governanca documental em um unico ambiente.') ?></div>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button type="button" class="btn btn-secondary" data-toggle-theme>Alternar tema</button>
                <div class="flex items-center gap-3">
                    <div class="avatar"><?= e(strtoupper(substr((string) ($currentUser['name'] ?? 'U'), 0, 1))) ?></div>
                    <div>
                        <div class="font-semibold"><?= e($currentUser['name'] ?? 'Usuario') ?></div>
                        <div class="text-xs text-muted"><?= e($currentUser['role'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        </header>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success"><?= e($flashSuccess) ?></div>
        <?php endif; ?>

        <?php if ($flashError): ?>
            <div class="alert alert-error"><?= e($flashError) ?></div>
        <?php endif; ?>

        <?php if (!empty($flashErrors)): ?>
            <div class="alert alert-error">
                <?php foreach ($flashErrors as $fieldMessages): ?>
                    <?php foreach ((array) $fieldMessages as $message): ?>
                        <div><?= e($message) ?></div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php require $viewFile; ?>
    </main>
</div>

<?php if (can_manage()): ?>
<div class="modal-overlay hidden" id="delete-modal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="badge badge-danger">Confirmacao obrigatoria</div>
        <h3 id="delete-modal-title" style="margin:1rem 0 .5rem; font-size:1.35rem;">Confirmar exclusao de registro</h3>
        <p class="subtitle" style="margin-top:0;">Registro selecionado: <strong data-delete-record-label>-</strong></p>
        <div class="inline-stat mb-4">
            <div class="font-semibold">Identificador unico</div>
            <div class="text-sm text-muted" data-delete-record-id>-</div>
        </div>
        <div class="alert alert-error">Esta operacao e irreversivel. O registro sera removido permanentemente apos a confirmacao.</div>
        <div class="alert alert-error hidden" data-delete-block-panel>
            <strong>Exclusao bloqueada.</strong>
            <div data-delete-block-message></div>
        </div>
        <form method="post" data-delete-form>
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-group mb-4" data-delete-password-group>
                <label class="label">Senha do usuario logado</label>
                <input class="input" type="password" name="current_password" autocomplete="current-password" required>
            </div>
            <div class="text-sm text-muted mb-6" data-delete-password-help>Para registros criticos, a exclusao so prossegue com a sua senha atual. Se houver vinculos dependentes, a remocao sera bloqueada automaticamente.</div>
            <div class="action-group action-group-modal">
                <button type="button" class="btn btn-secondary" data-close-delete-modal>Cancelar</button>
                <button type="submit" class="btn btn-action btn-action-delete" data-delete-submit>Confirmar Exclusao</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script src="<?= e(app_url('/public/assets/js/app.js')) ?>"></script>
</body>
</html>
