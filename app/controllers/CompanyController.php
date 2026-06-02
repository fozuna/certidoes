<?php

class CompanyController extends Controller
{
    public function index(): void
    {
        $this->render('companies/index', [
            'title' => 'Empresas',
            'companies' => (new Company())->all([
                'search' => Request::query('search'),
                'status' => Request::query('status'),
            ]),
        ]);
    }

    public function create(): void
    {
        $this->render('companies/form', ['title' => 'Nova empresa', 'company' => null]);
    }

    public function show(string $id): void
    {
        $company = (new Company())->find((int) $id);
        if (!$company) {
            $this->redirect('/companies', 'Empresa nao encontrada.', 'error');
        }

        $this->render('companies/show', ['title' => 'Visualizar empresa', 'company' => $company]);
    }

    public function store(): void
    {
        $data = $this->payload();
        $validator = new Validator();
        if (!$validator->validate($data, [
            'legal_name' => ['required', 'max:180'],
            'trade_name' => ['required', 'max:150'],
            'cnpj' => ['required', 'cnpj'],
            'responsible_name' => ['required', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'max:20'],
            'status' => ['required', 'in:Ativa,Inativa'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/companies/create', 'Revise os dados da empresa.', 'error');
        }

        $model = new Company();
        if ($model->cnpjExists($data['cnpj'])) {
            with_old($data);
            $this->redirect('/companies/create', 'Ja existe uma empresa com este CNPJ.', 'error');
        }

        $id = $model->create($data);
        clear_old();
        (new ActivityLog())->add('Empresas', 'Criacao', 'Empresa cadastrada com sucesso.', $id);
        $this->redirect('/companies', 'Empresa cadastrada com sucesso.');
    }

    public function edit(string $id): void
    {
        $company = (new Company())->find((int) $id);
        if (!$company) {
            $this->redirect('/companies', 'Empresa nao encontrada.', 'error');
        }

        $this->render('companies/form', ['title' => 'Editar empresa', 'company' => $company]);
    }

    public function update(string $id): void
    {
        $companyId = (int) $id;
        $data = $this->payload();
        $validator = new Validator();
        if (!$validator->validate($data, [
            'legal_name' => ['required', 'max:180'],
            'trade_name' => ['required', 'max:150'],
            'cnpj' => ['required', 'cnpj'],
            'responsible_name' => ['required', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'max:20'],
            'status' => ['required', 'in:Ativa,Inativa'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/companies/edit/' . $companyId, 'Revise os dados da empresa.', 'error');
        }

        $model = new Company();
        if ($model->cnpjExists($data['cnpj'], $companyId)) {
            with_old($data);
            $this->redirect('/companies/edit/' . $companyId, 'Ja existe uma empresa com este CNPJ.', 'error');
        }

        $model->updateRecord($companyId, $data);
        clear_old();
        (new ActivityLog())->add('Empresas', 'Atualizacao', 'Cadastro da empresa atualizado.', $companyId);
        $this->redirect('/companies', 'Empresa atualizada com sucesso.');
    }

    public function destroy(string $id): void
    {
        $companyId = (int) $id;
        $model = new Company();
        $company = $model->find($companyId);
        if (!$company) {
            $this->redirect('/companies', 'Empresa nao encontrada.', 'error');
        }

        $this->validateCurrentPasswordOrFail('/companies');
        $this->blockDeletionWhenDependenciesExist($model->dependencySummary($companyId), '/companies', 'a empresa selecionada');

        try {
            $deleted = $model->deleteRecord($companyId);
            if (!$deleted) {
                Logger::error('Exclusao de empresa sem efeito.', [
                    'company_id' => $companyId,
                    'user_id' => Auth::id(),
                ]);
                $this->redirect('/companies', 'Nenhuma empresa foi excluida. Atualize a listagem e tente novamente.', 'error');
            }

            (new ActivityLog())->add('Empresas', 'Exclusao', 'Empresa excluida: ' . $company['trade_name'], $companyId);
            $this->redirect('/companies', 'Empresa excluida com sucesso.');
        } catch (Throwable $exception) {
            Logger::error('Falha ao excluir empresa.', [
                'company_id' => $companyId,
                'user_id' => Auth::id(),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);
            $this->redirect('/companies', 'Nao foi possivel excluir a empresa no momento.', 'error');
        }
    }

    private function payload(): array
    {
        return [
            'legal_name' => trim((string) Request::input('legal_name')),
            'trade_name' => trim((string) Request::input('trade_name')),
            'cnpj' => trim((string) Request::input('cnpj')),
            'responsible_name' => trim((string) Request::input('responsible_name')),
            'email' => trim((string) Request::input('email')),
            'phone' => trim((string) Request::input('phone')),
            'status' => trim((string) Request::input('status')),
        ];
    }
}
