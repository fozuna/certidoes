<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;">Configuracoes</h2>
        <div class="subtitle">Parametros internos centralizados sem valores hardcoded fora do config principal e banco.</div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <form method="post" action="<?= e(app_url('/settings/update')) ?>">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label class="label">Rotulo da plataforma</label>
                    <input class="input" name="company_label" value="<?= e($settings['company_label'] ?? Config::get('APP_NAME')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">E-mail de suporte</label>
                    <input class="input" type="email" name="support_email" value="<?= e($settings['support_email'] ?? 'suporte@empresa.com.br') ?>" required>
                </div>
                <div class="form-group full">
                    <label class="label">Mensagem do dashboard</label>
                    <textarea class="textarea" name="dashboard_message" required><?= e($settings['dashboard_message'] ?? 'Monitoramento operacional de certidoes com foco em compliance, prazo e governanca.') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="label">Dias padrao para alerta</label>
                    <input class="input" type="number" name="default_alert_days" value="<?= e($settings['default_alert_days'] ?? Config::get('DEFAULT_ALERT_DAYS', 15)) ?>" required>
                </div>
            </div>
            <div class="toolbar mt-6"><button class="btn btn-primary" type="submit">Salvar configuracoes</button></div>
        </form>
    </div>
</div>
