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
<div class="login-shell">
    <section class="login-side">
        <div class="login-brand-block">
            <img class="brand-logo brand-logo-login" src="<?= e(app_url('/public/assets/images/logo1.png')) ?>" alt="Logomarca Controle de Certidoes">
            <h1 class="login-brand-title">CONTROLE DE CERTID&Otilde;ES</h1>
        </div>
    </section>
    <section class="auth-panel">
        <div style="width:min(100%, 480px);">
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
        </div>
    </section>
</div>
<script src="<?= e(app_url('/public/assets/js/app.js')) ?>"></script>
</body>
</html>
