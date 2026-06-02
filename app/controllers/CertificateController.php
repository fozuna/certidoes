<?php

class CertificateController extends Controller
{
    public function index(): void
    {
        $model = new Certificate();
        $this->render('certificates/index', [
            'title' => 'Certidoes',
            'certificates' => $model->all($this->filters()),
            'companies' => (new Company())->activeAll(),
            'types' => (new CertificateType())->activeAll(),
        ]);
    }

    public function create(): void
    {
        $this->render('certificates/form', [
            'title' => 'Nova certidao',
            'certificate' => null,
            'companies' => (new Company())->activeAll(),
            'types' => (new CertificateType())->activeAll(),
        ]);
    }

    public function store(): void
    {
        $data = $this->payload();
        $validator = new Validator();
        if (!$validator->validate($data, [
            'company_id' => ['required'],
            'certificate_type_id' => ['required'],
            'number' => ['required', 'max:120'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date'],
            'responsible_name' => ['required', 'max:120'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/certificates/create', 'Revise os dados da certidao.', 'error');
        }

        try {
            $data['file_name'] = Upload::certificate(Request::file('document_file'));
        } catch (Throwable $exception) {
            with_old($data);
            Logger::error('Falha ao processar upload', ['message' => $exception->getMessage()]);
            $this->redirect('/certificates/create', $exception->getMessage(), 'error');
        }

        $id = (new Certificate())->create($data);
        clear_old();
        (new ActivityLog())->add('Certidoes', 'Criacao', 'Certidao cadastrada no sistema.', $id);
        $this->redirect('/certificates', 'Certidao cadastrada com sucesso.');
    }

    public function edit(string $id): void
    {
        $certificate = (new Certificate())->find((int) $id);
        if (!$certificate) {
            $this->redirect('/certificates', 'Certidao nao encontrada.', 'error');
        }

        $this->render('certificates/form', [
            'title' => 'Editar certidao',
            'certificate' => $certificate,
            'companies' => (new Company())->activeAll(),
            'types' => (new CertificateType())->activeAll(),
        ]);
    }

    public function update(string $id): void
    {
        $certificateId = (int) $id;
        $data = $this->payload();
        $validator = new Validator();
        if (!$validator->validate($data, [
            'company_id' => ['required'],
            'certificate_type_id' => ['required'],
            'number' => ['required', 'max:120'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date'],
            'responsible_name' => ['required', 'max:120'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/certificates/edit/' . $certificateId, 'Revise os dados da certidao.', 'error');
        }

        try {
            $data['file_name'] = Upload::certificate(Request::file('document_file'));
        } catch (Throwable $exception) {
            with_old($data);
            Logger::error('Falha ao atualizar upload', ['message' => $exception->getMessage()]);
            $this->redirect('/certificates/edit/' . $certificateId, $exception->getMessage(), 'error');
        }

        (new Certificate())->updateRecord($certificateId, $data);
        clear_old();
        (new ActivityLog())->add('Certidoes', 'Atualizacao', 'Certidao atualizada com sucesso.', $certificateId);
        $this->redirect('/certificates', 'Certidao atualizada com sucesso.');
    }

    public function show(string $id): void
    {
        $certificateId = (int) $id;
        $model = new Certificate();
        $certificate = $model->find($certificateId);
        if (!$certificate) {
            $this->redirect('/certificates', 'Certidao nao encontrada.', 'error');
        }

        $this->render('certificates/show', [
            'title' => 'Detalhes da certidao',
            'certificate' => $certificate,
            'history' => $model->history($certificateId),
        ]);
    }

    public function destroy(string $id): void
    {
        $certificateId = (int) $id;
        $model = new Certificate();
        $certificate = $model->find($certificateId);
        if (!$certificate) {
            $this->redirect('/certificates', 'Certidao nao encontrada.', 'error');
        }

        $this->validateCurrentPasswordOrFail('/certificates');

        $identifier = sprintf(
            '%s - %s',
            (string) $certificate['number'],
            (string) ($certificate['trade_name'] ?: $certificate['legal_name'])
        );

        try {
            $deleted = $model->deleteRecord($certificateId);
            if (!$deleted) {
                Logger::error('Exclusao de certidao sem efeito.', [
                    'certificate_id' => $certificateId,
                    'user_id' => Auth::id(),
                ]);
                $this->redirect('/certificates', 'Nenhuma certidao foi excluida. Atualize a listagem e tente novamente.', 'error');
            }

            (new ActivityLog())->add('Certidoes', 'Exclusao', 'Certidao excluida: ' . $identifier, $certificateId);
            $this->redirect('/certificates', 'Certidao excluida com sucesso.');
        } catch (Throwable $exception) {
            Logger::error('Falha ao excluir certidao.', [
                'certificate_id' => $certificateId,
                'user_id' => Auth::id(),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);
            $this->redirect('/certificates', 'Nao foi possivel excluir a certidao no momento.', 'error');
        }
    }

    private function payload(): array
    {
        return [
            'company_id' => trim((string) Request::input('company_id')),
            'certificate_type_id' => trim((string) Request::input('certificate_type_id')),
            'number' => trim((string) Request::input('number')),
            'issue_date' => trim((string) Request::input('issue_date')),
            'expiry_date' => trim((string) Request::input('expiry_date')),
            'responsible_name' => trim((string) Request::input('responsible_name')),
            'notes' => trim((string) Request::input('notes')),
        ];
    }

    private function filters(): array
    {
        return [
            'company_id' => Request::query('company_id'),
            'certificate_type_id' => Request::query('certificate_type_id'),
            'status' => Request::query('status'),
            'search' => Request::query('search'),
            'period_start' => Request::query('period_start'),
            'period_end' => Request::query('period_end'),
        ];
    }
}
