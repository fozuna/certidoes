<?php

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->render('settings/index', [
            'title' => 'Configuracoes',
            'settings' => (new Setting())->all(),
        ]);
    }

    public function update(): void
    {
        $data = [
            'company_label' => trim((string) Request::input('company_label')),
            'support_email' => trim((string) Request::input('support_email')),
            'dashboard_message' => trim((string) Request::input('dashboard_message')),
            'default_alert_days' => trim((string) Request::input('default_alert_days')),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'company_label' => ['required', 'max:120'],
            'support_email' => ['required', 'email'],
            'dashboard_message' => ['required', 'max:220'],
            'default_alert_days' => ['required'],
        ])) {
            Session::flash('errors', $validator->errors());
            $this->redirect('/settings', 'Revise os dados de configuracao.', 'error');
        }

        (new Setting())->updateMany($data);
        (new ActivityLog())->add('Configuracoes', 'Atualizacao', 'Parametros da aplicacao atualizados.');
        $this->redirect('/settings', 'Configuracoes atualizadas com sucesso.');
    }
}
