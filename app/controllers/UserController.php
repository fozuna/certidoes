<?php

class UserController extends Controller
{
    public function index(): void
    {
        $this->render('users/index', [
            'title' => 'Usuarios',
            'users' => (new User())->all([
                'search' => Request::query('search'),
                'status' => Request::query('status'),
            ]),
        ]);
    }

    public function create(): void
    {
        $this->render('users/form', ['title' => 'Novo usuario', 'user' => null]);
    }

    public function show(string $id): void
    {
        $user = (new User())->findDetailed((int) $id);
        if (!$user) {
            $this->redirect('/users', 'Usuario nao encontrado.', 'error');
        }

        $this->render('users/show', ['title' => 'Visualizar usuario', 'user' => $user]);
    }

    public function store(): void
    {
        $data = $this->payload();
        $validator = new Validator();
        $rules = [
            'name' => ['required', 'max:120'],
            'email' => ['required', 'email'],
            'role' => ['required', 'in:Administrador,Gestor,Visualizador'],
            'password' => ['required', 'min:6', 'confirmed'],
        ];

        if (!$validator->validate($data, $rules)) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/users/create', 'Revise os dados do usuario.', 'error');
        }

        $model = new User();
        if ($model->emailExists($data['email'])) {
            with_old($data);
            $this->redirect('/users/create', 'Ja existe um usuario com este e-mail.', 'error');
        }

        $id = $model->create($data);
        clear_old();
        (new ActivityLog())->add('Usuarios', 'Criacao', 'Usuario cadastrado no sistema.', $id);
        $this->redirect('/users', 'Usuario cadastrado com sucesso.');
    }

    public function edit(string $id): void
    {
        $user = (new User())->find((int) $id);
        if (!$user) {
            $this->redirect('/users', 'Usuario nao encontrado.', 'error');
        }

        $this->render('users/form', ['title' => 'Editar usuario', 'user' => $user]);
    }

    public function update(string $id): void
    {
        $userId = (int) $id;
        $data = $this->payload();
        $validator = new Validator();
        $rules = [
            'name' => ['required', 'max:120'],
            'email' => ['required', 'email'],
            'role' => ['required', 'in:Administrador,Gestor,Visualizador'],
        ];

        if (!empty($data['password'])) {
            $rules['password'] = ['min:6', 'confirmed'];
        }

        if (!$validator->validate($data, $rules)) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/users/edit/' . $userId, 'Revise os dados do usuario.', 'error');
        }

        $model = new User();
        if ($model->emailExists($data['email'], $userId)) {
            with_old($data);
            $this->redirect('/users/edit/' . $userId, 'Ja existe um usuario com este e-mail.', 'error');
        }

        $model->updateRecord($userId, $data);
        clear_old();
        (new ActivityLog())->add('Usuarios', 'Atualizacao', 'Cadastro de usuario atualizado.', $userId);
        $this->redirect('/users', 'Usuario atualizado com sucesso.');
    }

    public function toggle(string $id): void
    {
        $userId = (int) $id;
        if ($userId === (int) Auth::id()) {
            $this->redirect('/users', 'Nao e permitido desativar o proprio usuario.', 'error');
        }

        (new User())->toggle($userId);
        (new ActivityLog())->add('Usuarios', 'Status', 'Status do usuario alterado.', $userId);
        $this->redirect('/users', 'Status do usuario alterado com sucesso.');
    }

    public function destroy(string $id): void
    {
        $userId = (int) $id;
        if ($userId === (int) Auth::id()) {
            $this->redirect('/users', 'Nao e permitido excluir o proprio usuario autenticado.', 'error');
        }

        $model = new User();
        $user = $model->findDetailed($userId);
        if (!$user) {
            $this->redirect('/users', 'Usuario nao encontrado.', 'error');
        }

        $this->validateCurrentPasswordOrFail('/users');
        $this->blockDeletionWhenDependenciesExist($model->dependencySummary($userId), '/users', 'o usuario selecionado');

        try {
            $deleted = $model->deleteRecord($userId);
            if (!$deleted) {
                Logger::error('Exclusao de usuario sem efeito.', [
                    'user_id' => $userId,
                    'actor_id' => Auth::id(),
                ]);
                $this->redirect('/users', 'Nenhum usuario foi excluido. Atualize a listagem e tente novamente.', 'error');
            }

            (new ActivityLog())->add('Usuarios', 'Exclusao', 'Usuario excluido do sistema: ' . $user['email'], $userId);
            $this->redirect('/users', 'Usuario excluido com sucesso.');
        } catch (Throwable $exception) {
            Logger::error('Falha ao excluir usuario.', [
                'user_id' => $userId,
                'actor_id' => Auth::id(),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);
            $this->redirect('/users', 'Nao foi possivel excluir o usuario no momento.', 'error');
        }
    }

    private function payload(): array
    {
        return [
            'name' => trim((string) Request::input('name')),
            'email' => trim((string) Request::input('email')),
            'role' => trim((string) Request::input('role')),
            'is_active' => (int) Request::input('is_active', 1),
            'password' => (string) Request::input('password'),
            'password_confirmation' => (string) Request::input('password_confirmation'),
        ];
    }
}
