<?php
$chartPayload = [
    'labels' => array_column($chartBase, 'label'),
    'values' => array_map('intval', array_column($chartBase, 'total')),
    'colors' => ['#0d1321', '#1b263b', '#32415d', '#E8D9BB', '#C9B48A', '#F5F5DC'],
];
?>
<div class="grid-metrics mb-6">
    <div class="metric">
        <div class="text-muted">Certidoes vigentes</div>
        <div class="metric-value"><?= e((string) ($metrics['vigente'] ?? 0)) ?></div>
        <div class="kpi-trend">Base regular dentro da validade</div>
    </div>
    <div class="metric">
        <div class="text-muted">Proximas do vencimento</div>
        <div class="metric-value"><?= e((string) ($metrics['proxima'] ?? 0)) ?></div>
        <div class="kpi-trend">Exigem acao preventiva imediata</div>
    </div>
    <div class="metric">
        <div class="text-muted">Certidoes vencidas</div>
        <div class="metric-value"><?= e((string) ($metrics['vencida'] ?? 0)) ?></div>
        <div class="kpi-trend">Itens fora de conformidade</div>
    </div>
    <div class="metric">
        <div class="text-muted">Pendencias cadastrais</div>
        <div class="metric-value"><?= e((string) ($metrics['pendente'] ?? 0)) ?></div>
        <div class="kpi-trend">Cadastro ou documento incompleto</div>
    </div>
</div>

<div class="grid-2 mb-6">
    <div class="card chart-card">
        <div class="card-body">
            <div class="card-header">
                <div>
                    <div class="font-bold">Curva de vencimentos</div>
                    <div class="subtitle">Distribuicao dos vencimentos por periodo</div>
                </div>
                <div class="badge badge-info">Planejamento</div>
            </div>
            <canvas width="760" height="280" data-chart='<?= e(json_encode($chartPayload, JSON_UNESCAPED_UNICODE)) ?>'></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="card-header">
                <div>
                    <div class="font-bold">Alertas internos</div>
                    <div class="subtitle">Fila priorizada por risco de vencimento</div>
                </div>
            </div>
            <div class="timeline">
                <?php foreach ($alerts as $alert): ?>
                    <div class="timeline-item">
                        <div class="font-semibold"><?= e($alert['trade_name']) ?></div>
                        <div class="text-sm text-muted"><?= e($alert['certificate_type_name']) ?> - vence em <?= e(format_date($alert['expiry_date'])) ?></div>
                        <div class="mt-4"><span class="<?= e(status_badge_class($alert['status'])) ?>"><?= e($alert['status']) ?></span></div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$alerts): ?>
                    <div class="empty-state">Nenhum alerta prioritario no momento.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-body">
            <div class="card-header">
                <div>
                    <div class="font-bold">Ranking de vencimentos proximos</div>
                    <div class="subtitle">Ordenado pelo menor prazo restante</div>
                </div>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Empresa</th>
                        <th>Tipo</th>
                        <th>Vencimento</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($ranking as $row): ?>
                        <tr>
                            <td><?= e($row['trade_name'] ?: $row['legal_name']) ?></td>
                            <td><?= e($row['certificate_type_name']) ?></td>
                            <td><?= e(format_date($row['expiry_date'])) ?></td>
                            <td><span class="<?= e(status_badge_class($row['status'])) ?>"><?= e($row['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="card-header">
                <div>
                    <div class="font-bold">Ultimas movimentacoes</div>
                    <div class="subtitle">Rastreabilidade operacional basica</div>
                </div>
            </div>
            <div class="timeline">
                <?php foreach ($activity as $item): ?>
                    <div class="timeline-item">
                        <div class="font-semibold"><?= e($item['module']) ?> - <?= e($item['action']) ?></div>
                        <div class="text-sm text-muted"><?= e($item['description']) ?></div>
                        <div class="text-xs text-muted"><?= e($item['user_name'] ?? 'Sistema') ?> em <?= e(date('d/m/Y H:i', strtotime((string) $item['created_at']))) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="section-title mt-6">
                <div>
                    <div class="font-bold">Empresas com pendencias</div>
                    <div class="subtitle">Maiores concentracoes de risco</div>
                </div>
            </div>
            <div class="inline-list">
                <?php foreach ($companiesWithIssues as $company): ?>
                    <div class="inline-stat">
                        <div class="font-semibold"><?= e($company['trade_name'] ?: $company['legal_name']) ?></div>
                        <div class="text-sm text-muted"><?= e((string) $company['issues']) ?> pendencias</div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$companiesWithIssues): ?>
                    <div class="empty-state">Nenhuma empresa com pendencia critica.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
