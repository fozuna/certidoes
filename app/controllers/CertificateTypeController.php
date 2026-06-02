<?php

class CertificateTypeController extends Controller
{
    public function index(): void
    {
        $this->render('certificate_types/index', [
            'title' => 'Tipos de certidao',
            'types' => (new CertificateType())->all([
                'search' => Request::query('search'),
                'is_active' => Request::query('is_active'),
            ]),
        ]);
    }

    public function create(): void
    {
        $this->render('certificate_types/form', ['title' => 'Novo tipo de certidao', 'type' => null]);
    }

    public function show(string $id): void
    {
        $type = (new CertificateType())->find((int) $id);
        if (!$type) {
            $this->redirect('/certificate-types', 'Tipo de certidao nao encontrado.', 'error');
        }

        $this->render('certificate_types/show', ['title' => 'Visualizar tipo de certidao', 'type' => $type]);
    }

    public function store(): void
    {
        $data = $this->payload();
        $validator = new Validator();
        if (!$validator->validate($data, [
            'name' => ['required', 'max:120'],
            'issuing_body' => ['required', 'max:120'],
            'description' => ['required', 'max:500'],
            'alert_days' => ['required'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/certificate-types/create', 'Revise os dados do tipo de certidao.', 'error');
        }

        $id = (new CertificateType())->create($data);
        clear_old();
        (new ActivityLog())->add('Tipos de certidao', 'Criacao', 'Tipo de certidao cadastrado.', $id);
        $this->redirect('/certificate-types', 'Tipo de certidao cadastrado com sucesso.');
    }

    public function edit(string $id): void
    {
        $type = (new CertificateType())->find((int) $id);
        if (!$type) {
            $this->redirect('/certificate-types', 'Tipo de certidao nao encontrado.', 'error');
        }

        $this->render('certificate_types/form', ['title' => 'Editar tipo de certidao', 'type' => $type]);
    }

    public function update(string $id): void
    {
        $typeId = (int) $id;
        $data = $this->payload();
        $validator = new Validator();
        if (!$validator->validate($data, [
            'name' => ['required', 'max:120'],
            'issuing_body' => ['required', 'max:120'],
            'description' => ['required', 'max:500'],
            'alert_days' => ['required'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/certificate-types/edit/' . $typeId, 'Revise os dados do tipo de certidao.', 'error');
        }

        (new CertificateType())->updateRecord($typeId, $data);
        clear_old();
        (new ActivityLog())->add('Tipos de certidao', 'Atualizacao', 'Tipo de certidao atualizado.', $typeId);
        $this->redirect('/certificate-types', 'Tipo de certidao atualizado com sucesso.');
    }

    public function destroy(string $id): void
    {
        $typeId = (int) $id;
        $model = new CertificateType();
        $type = $model->find($typeId);
        if (!$type) {
            $this->redirect('/certificate-types', 'Tipo de certidao nao encontrado.', 'error');
        }

        $this->validateCurrentPasswordOrFail('/certificate-types');
        $this->blockDeletionWhenDependenciesExist($model->dependencySummary($typeId), '/certificate-types', 'o tipo de certidao selecionado');

        $model->deleteRecord($typeId);
        (new ActivityLog())->add('Tipos de certidao', 'Exclusao', 'Tipo de certidao excluido: ' . $type['name'], $typeId);
        $this->redirect('/certificate-types', 'Tipo de certidao excluido com sucesso.');
    }

    private function payload(): array
    {
        return [
            'name' => trim((string) Request::input('name')),
            'issuing_body' => trim((string) Request::input('issuing_body')),
            'description' => trim((string) Request::input('description')),
            'periodicity_days' => trim((string) Request::input('periodicity_days')),
            'alert_days' => trim((string) Request::input('alert_days')),
            'is_required' => (int) Request::input('is_required', 1),
            'is_active' => (int) Request::input('is_active', 1),
        ];
    }
}

