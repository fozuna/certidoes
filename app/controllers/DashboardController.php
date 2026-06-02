<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        try {
            $certificateModel = new Certificate();
            $metrics = $certificateModel->dashboardMetrics();
            $chartBase = $certificateModel->byMonth();

            $this->render('dashboard/index', [
                'title' => 'Dashboard',
                'metrics' => $metrics,
                'ranking' => $certificateModel->expiringRanking(),
                'alerts' => $certificateModel->alerts(),
                'companiesWithIssues' => $certificateModel->companiesWithIssues(),
                'activity' => (new ActivityLog())->recent(),
                'chartBase' => $chartBase,
                'expiredByCompany' => $certificateModel->overdueCountByCompany(),
            ]);
        } catch (Throwable $exception) {
            Logger::error('Falha ao carregar dashboard.', [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);

            Session::flash('error', 'O login foi realizado, mas o dashboard nao conseguiu carregar todos os dados. Verifique a importacao completa do banco e os logs tecnicos do ambiente.');

            $this->render('dashboard/index', [
                'title' => 'Dashboard',
                'metrics' => [
                    'vigente' => 0,
                    'vencida' => 0,
                    'proxima' => 0,
                    'pendente' => 0,
                    'total' => 0,
                ],
                'ranking' => [],
                'alerts' => [],
                'companiesWithIssues' => [],
                'activity' => [],
                'chartBase' => [],
                'expiredByCompany' => [],
            ]);
        }
    }
}
