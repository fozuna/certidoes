<?php

class ReportController extends Controller
{
    public function index(): void
    {
        $filters = $this->filters();
        $rows = (new Certificate())->reportData($filters);

        $this->render('reports/index', [
            'title' => 'Relatorios',
            'rows' => $rows,
            'filters' => $filters,
            'companies' => (new Company())->activeAll(),
            'types' => (new CertificateType())->activeAll(),
        ]);
    }

    public function exportExcel(): void
    {
        $rows = (new Certificate())->reportData($this->filters());
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename=relatorio-certidoes.xls');
        echo "Empresa\tTipo\tNumero\tEmissao\tVencimento\tStatus\tResponsavel\n";
        foreach ($rows as $row) {
            echo implode("\t", [
                $row['trade_name'] ?: $row['legal_name'],
                $row['certificate_type_name'],
                $row['number'],
                format_date($row['issue_date']),
                format_date($row['expiry_date']),
                $row['status'],
                $row['responsible_name'],
            ]) . "\n";
        }
        exit;
    }

    public function exportPdf(): void
    {
        $rows = (new Certificate())->reportData($this->filters());
        $pdf = $this->buildSimplePdf($rows);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename=relatorio-certidoes.pdf');
        echo $pdf;
        exit;
    }

    private function filters(): array
    {
        return [
            'company_id' => Request::query('company_id'),
            'certificate_type_id' => Request::query('certificate_type_id'),
            'status' => Request::query('status'),
            'period_start' => Request::query('period_start'),
            'period_end' => Request::query('period_end'),
            'search' => Request::query('search'),
        ];
    }

    private function buildSimplePdf(array $rows): string
    {
        $lines = [
            'Relatorio de Certidoes Empresariais',
            'Gerado em: ' . date('d/m/Y H:i'),
            '-----------------------------------------',
        ];

        foreach ($rows as $row) {
            $lines[] = sprintf(
                '%s | %s | %s | %s | %s',
                substr((string) ($row['trade_name'] ?: $row['legal_name']), 0, 28),
                substr((string) $row['certificate_type_name'], 0, 18),
                format_date($row['expiry_date']),
                substr((string) $row['status'], 0, 12),
                substr((string) $row['responsible_name'], 0, 16)
            );
        }

        if (count($lines) === 3) {
            $lines[] = 'Nenhum registro encontrado para os filtros.';
        }

        $y = 790;
        $content = "BT\n/F1 10 Tf\n";
        foreach ($lines as $line) {
            $safe = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $content .= sprintf("1 0 0 1 50 %d Tm (%s) Tj\n", $y, $safe);
            $y -= 16;
        }
        $content .= 'ET';

        $objects = [];
        $objects[] = '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj';
        $objects[] = '2 0 obj << /Type /Pages /Count 1 /Kids [3 0 R] >> endobj';
        $objects[] = '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj';
        $objects[] = '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj';
        $objects[] = '5 0 obj << /Length ' . strlen($content) . ' >> stream' . "\n" . $content . "\nendstream endobj";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object . "\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref' . "\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf('%010d 00000 n ', $offsets[$i]) . "\n";
        }
        $pdf .= 'trailer << /Size ' . (count($objects) + 1) . ' /Root 1 0 R >>' . "\nstartxref\n" . $xref . "\n%%EOF";

        return $pdf;
    }
}
