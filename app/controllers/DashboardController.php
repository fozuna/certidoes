<?php

class DashboardController extends Controller
{
    public function index(): void
    {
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
    }
}
